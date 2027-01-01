import DatetimePicker from '@/components/date-picker'
import { Day } from '@/components/date-picker/interfaces'
import dataGet from '@/utils/dataGet'
import FluentDate from '@/utils/date'
import { AlpineMock, sleep } from '@tests/helpers'
import Alpine from 'alpinejs'

type Options = {
  model?: any
  multiple?: boolean
  range?: boolean
  raw?: string
  displayFormat?: string
  requiresConfirmation?: boolean
  withoutTime?: boolean
  withoutTimezone?: boolean
  parseFormat?: string
  server?: string
  user?: string
  min?: string
  max?: string
}

const noModifiers = {
  live: false,
  blur: false,
  debounce: { exists: false, delay: 250 },
  throttle: { exists: false, delay: 250 }
}

const flushWatchers = () => sleep(0)

const mountPicker = async (options: Options = {}) => {
  const state = { model: options.model ?? null, writes: [] as any[] }

  let syncFromServer: CallableFunction = jest.fn()

  window.Livewire = {
    find: () => ({
      watch: (_name: string, callback: CallableFunction) => (syncFromServer = callback),
      get: () => state.model,
      $set: (_name: string, value: any) => {
        state.model = value
        state.writes.push(value)
      }
    })
  } as any

  const picker = Alpine.reactive(new DatetimePicker() as any) as DatetimePicker

  picker.$watch = (name, callback) => (Alpine as any).watch(() => dataGet(picker, name), callback)
  picker.$nextTick = callback => callback()
  picker.$refs = {
    popover: document.createElement('div'),
    timesContainer: document.createElement('div'),
    container: document.createElement('div'),
    optionsContainer: document.createElement('div'),
    rawInput: document.createElement('input')
  }
  picker.$props = {
    config: { requiresConfirmation: options.requiresConfirmation ?? false, readonly: false, disabled: false },
    timezone: {
      enabled: !options.withoutTimezone,
      server: options.server ?? 'UTC',
      user: options.user ?? 'UTC'
    },
    calendar: {
      range: options.range ?? false,
      multiple: { enabled: options.multiple ?? false, max: 0 },
      weekDays: [],
      startOfWeek: 0,
      monthNames: [],
      min: options.min ?? null,
      max: options.max ?? null,
      allowedDates: [],
      disabled: { years: [], months: [], weekdays: [], dates: [], pastDates: false }
    },
    timePicker: {
      enabled: !options.withoutTime && !options.multiple && !options.range,
      interval: 1,
      is12H: true,
      min: 0,
      max: 24
    },
    input: { parseFormat: options.parseFormat ?? '', displayFormat: options.displayFormat ?? null },
    wireModel: { exists: true, livewireId: 'id', name: 'model', modifiers: noModifiers },
    alpineModel: { exists: false, name: '', modifiers: noModifiers }
  }

  picker.$refs.rawInput.value = options.raw ?? ''
  picker.init()

  await flushWatchers()

  return {
    picker,
    state,
    setFromServer: async (model: any) => {
      state.model = model
      syncFromServer(model)

      await flushWatchers()
    },
    pick: async (date: string) => {
      const day = new FluentDate(date)

      picker.selectDay({ date, year: day.getYear(), month: day.getMonth() } as Day)

      await flushWatchers()
    },
    scrollTimeTo: async (time: string) => {
      picker.time = time

      await flushWatchers()
    }
  }
}

describe('Testing the datetime picker component', () => {
  window.Alpine = AlpineMock

  afterEach(() => (FluentDate.localTimezone = null))

  describe('multiple dates', () => {
    it.each([[null], [[]]])('should select the first date when the model starts as %j', async model => {
      const { state, pick } = await mountPicker({ model, multiple: true })

      await pick('2025-08-10')

      expect(state.model).toEqual(['2025-08-10'])
    })

    it('should not write the dates back when it loads', async () => {
      const { state } = await mountPicker({ model: ['2025-08-10', '2025-08-12'], multiple: true })

      expect(state.writes).toEqual([])
    })

    it('should add and remove dates', async () => {
      const { state, pick } = await mountPicker({ model: ['2025-08-10'], multiple: true })

      await pick('2025-08-12')
      expect(state.model).toEqual(['2025-08-10', '2025-08-12'])

      await pick('2025-08-10')
      expect(state.model).toEqual(['2025-08-12'])
    })
  })

  describe('range', () => {
    const range = { start: '2025-09-05', end: '2025-09-10' }

    it('should save the range only when both days are picked', async () => {
      const { state, pick } = await mountPicker({ range: true })

      await pick('2025-09-05')
      expect(state.writes).toEqual([])

      await pick('2025-09-10')
      expect(state.model).toEqual(range)
    })

    it('should order the days', async () => {
      const { state, pick } = await mountPicker({ range: true })

      await pick('2025-09-10')
      await pick('2025-09-05')

      expect(state.model).toEqual(range)
    })

    it('should accept a range of one day', async () => {
      const { state, pick } = await mountPicker({ range: true })

      await pick('2025-09-05')
      await pick('2025-09-05')

      expect(state.model).toEqual({ start: '2025-09-05', end: '2025-09-05' })
    })

    it('should start a new range after a complete one', async () => {
      const { state, pick } = await mountPicker({ range: true, model: range })

      await pick('2025-09-20')
      expect(state.model).toEqual(range)

      await pick('2025-09-22')
      expect(state.model).toEqual({ start: '2025-09-20', end: '2025-09-22' })
    })

    it('should mark the limits and the days between them', async () => {
      const { picker, pick } = await mountPicker({ range: true, model: range })
      const day = (date: string) => picker.fluentDateToDay(new FluentDate(date))

      expect(day('2025-09-04')).toMatchObject({ isSelected: false, isInRange: false })
      expect(day('2025-09-05')).toMatchObject({ isSelected: true, isInRange: true })
      expect(day('2025-09-07')).toMatchObject({ isSelected: false, isInRange: true })
      expect(day('2025-09-10')).toMatchObject({ isSelected: true, isInRange: true })

      await pick('2025-09-20')

      expect(day('2025-09-20')).toMatchObject({ isSelected: true, isInRange: false })
      expect(day('2025-09-07')).toMatchObject({ isSelected: false, isInRange: false })
    })

    it.each([[null], [[]], [{ start: null, end: null }], [{ start: '2025-09-05', end: null }]])(
      'should start empty with the model %j',
      async model => {
        const { picker, state } = await mountPicker({ range: true, model })

        expect(picker.selectedDates).toEqual([])
        expect(picker.display).toBeNull()
        expect(state.writes).toEqual([])
      }
    )

    it('should keep the days in any timezone', async () => {
      const { picker, state, pick } = await mountPicker({ range: true, model: range, user: 'America/Sao_Paulo' })

      expect(picker.selectedDates.map(date => date.toDateString())).toEqual(['2025-09-05', '2025-09-10'])

      await pick('2025-09-20')
      await pick('2025-09-22')

      expect(state.model).toEqual({ start: '2025-09-20', end: '2025-09-22' })
    })

    it('should read dates that come from the server as instants', async () => {
      const { picker } = await mountPicker({
        range: true,
        server: 'Europe/Berlin',
        model: { start: '2025-09-04T22:00:00.000000Z', end: '2025-09-09T22:00:00.000000Z' }
      })

      expect(picker.selectedDates.map(date => date.toDateString())).toEqual(['2025-09-05', '2025-09-10'])
    })

    it('should show the range and the pending start', async () => {
      const { picker, pick } = await mountPicker({ range: true, model: range, displayFormat: 'DD/MM/YYYY' })

      expect(picker.display).toBe('05/09/2025 – 10/09/2025')

      await pick('2025-09-20')

      expect(picker.display).toBe('20/09/2025 – …')
    })

    it('should send and restore the range of a form', async () => {
      const { picker } = await mountPicker({ range: true, raw: JSON.stringify(range) })

      expect(picker.selectedDates).toHaveLength(2)
      expect(picker.selectedRawValue).toBe(JSON.stringify(range))
    })

    it('should send nothing from an empty form field', async () => {
      const { picker } = await mountPicker({ range: true })

      expect(picker.selectedRawValue).toBe('')
    })

    it('should not write a complete range back when it loads', async () => {
      const { state } = await mountPicker({ range: true, model: range })

      expect(state.writes).toEqual([])
    })

    it.each([
      [null, 0],
      [{ start: null, end: null }, 0],
      [{ start: '2025-09-20', end: null }, 0],
      [{ start: '2025-09-20', end: '2025-09-22' }, 2]
    ])('should follow the server to %j without writing it back', async (model, dates) => {
      const { picker, state, setFromServer } = await mountPicker({ range: true, model: range })

      await setFromServer(model)

      expect(picker.selectedDates).toHaveLength(dates)
      expect(state.model).toEqual(model)
      expect(state.writes).toEqual([])
    })

    it('should clear both dates', async () => {
      const { picker, state } = await mountPicker({ range: true, model: range })

      picker.clear()

      expect(state.model).toEqual({ start: null, end: null })
      expect(picker.display).toBeNull()
    })

    it('should forget the pending start when the calendar closes', async () => {
      const { picker, state, pick } = await mountPicker({ range: true, model: range, displayFormat: 'DD/MM/YYYY' })

      picker.positionable.open()
      await pick('2025-09-20')
      picker.positionable.close()
      await flushWatchers()

      expect(state.model).toEqual(range)
      expect(picker.display).toBe('05/09/2025 – 10/09/2025')
    })

    it('should close after the second day unless it needs confirmation', async () => {
      const automatic = await mountPicker({ range: true })

      automatic.picker.positionable.open()
      await automatic.pick('2025-09-05')
      expect(automatic.picker.positionable.isOpen()).toBeTrue()

      await automatic.pick('2025-09-10')
      expect(automatic.picker.positionable.isOpen()).toBeFalse()

      const confirmed = await mountPicker({ range: true, requiresConfirmation: true })

      confirmed.picker.positionable.open()
      await confirmed.pick('2025-09-05')
      await confirmed.pick('2025-09-10')
      expect(confirmed.picker.positionable.isOpen()).toBeTrue()
    })

    it('should go back to the previous range on cancel', async () => {
      const { picker, state, pick } = await mountPicker({ range: true, model: range, requiresConfirmation: true })

      picker.positionable.open()
      await flushWatchers()
      await pick('2025-09-20')
      await pick('2025-09-22')
      picker.cancel()

      expect(state.model).toEqual(range)
    })
  })

  describe('dates without time', () => {
    it.each([
      ['UTC', 'Europe/Amsterdam'],
      ['UTC', 'America/Sao_Paulo'],
      ['Asia/Tokyo', 'America/Sao_Paulo']
    ])('should save the picked day with the server in %s and the user in %s', async (server, user) => {
      const { state, pick } = await mountPicker({ withoutTime: true, server, user })

      await pick('2025-08-20')

      expect(state.model).toBe('2025-08-20')
    })

    it.each([
      ['UTC', 'Europe/Amsterdam'],
      ['UTC', 'America/Sao_Paulo'],
      ['Asia/Tokyo', 'America/Sao_Paulo']
    ])('should show the saved day with the server in %s and the user in %s', async (server, user) => {
      const { picker } = await mountPicker({ model: '2025-08-20', withoutTime: true, server, user })

      expect(picker.selected?.toDateString()).toBe('2025-08-20')
    })

    it.each([
      ['2025-09-29T22:00:00.000000Z', false],
      ['2025-09-29T22:00:00.000000Z', true],
      ['2025-09-30T00:00:00+02:00', false]
    ])('should show the server day of the instant %s when without timezone is %s', async (model, withoutTimezone) => {
      const { picker } = await mountPicker({
        model,
        withoutTimezone,
        withoutTime: true,
        server: 'Europe/Berlin',
        user: 'America/Sao_Paulo'
      })

      expect(picker.selected?.toDateString()).toBe('2025-09-30')
    })

    it('should not read a day-first date as an instant', async () => {
      const { state, picker, pick } = await mountPicker({
        model: '10-08-2025',
        withoutTime: true,
        parseFormat: 'DD-MM-YYYY',
        user: 'America/Sao_Paulo'
      })

      expect(picker.selected?.toDateString()).toBe('2025-08-10')

      await pick('2025-08-20')

      expect(state.model).toBe('20-08-2025')
    })

    it('should keep converting the timezone when the format has a time', async () => {
      const { state, picker, pick } = await mountPicker({
        model: '2025-08-09 22:00:00',
        withoutTime: true,
        parseFormat: 'YYYY-MM-DD HH:mm:ss',
        user: 'Europe/Amsterdam'
      })

      expect(picker.selected?.toDateString()).toBe('2025-08-10')

      await pick('2025-08-20')

      expect(state.model).toBe('2025-08-19 22:00:00')
    })
  })

  describe('time limits', () => {
    it('should lower the time when moving to the max day', async () => {
      const { state, pick } = await mountPicker({ model: '2025-09-18 15:00:00', max: '2025-09-20T13:00' })

      await pick('2025-09-20')

      expect(state.model).toBe('2025-09-20 13:00:00')
    })

    it('should raise the time when moving to the min day', async () => {
      const { state, pick } = await mountPicker({ model: '2025-09-18 08:00:00', min: '2025-09-16T10:30' })

      await pick('2025-09-16')

      expect(state.model).toBe('2025-09-16 10:30:00')
    })

    it('should start at the min time when the first pick is the min day', async () => {
      const { state, pick } = await mountPicker({ min: '2025-09-16T10:30' })

      await pick('2025-09-16')

      expect(state.model).toBe('2025-09-16 10:30:00')
    })

    it('should not scroll the time past the max', async () => {
      const { state, picker, scrollTimeTo } = await mountPicker({ model: '2025-09-20 12:00:00', max: '2025-09-20T13:00' })

      await scrollTimeTo('18:00:00')

      expect(state.model).toBe('2025-09-20 13:00:00')
      expect(picker.time).toBe('13:00:00')
    })

    it('should keep the time on the days between the limits', async () => {
      const { state, pick } = await mountPicker({
        model: '2025-09-18 15:00:00',
        min: '2025-09-16T20:00',
        max: '2025-09-20T13:00'
      })

      await pick('2025-09-19')

      expect(state.model).toBe('2025-09-19 15:00:00')
    })

    it.each([
      ['min', { model: '2025-09-16 08:00:00', min: '2025-09-16T10:30' }],
      ['max', { model: '2025-09-20 18:00:00', max: '2025-09-20T13:00' }]
    ])('should not change a saved value that is past the %s', async (_limit, options) => {
      const { state, picker } = await mountPicker(options)

      expect(state.writes).toEqual([])
      expect(picker.time).toBe(options.model.split(' ')[1])
    })

    it('should read the limits in the timezone of the server', async () => {
      const { state, scrollTimeTo } = await mountPicker({
        model: '2025-09-16 15:00:00',
        min: '2025-09-16T10:30',
        max: '2025-09-16T20:00',
        user: 'America/Sao_Paulo'
      })

      await scrollTimeTo('09:00:00')
      expect(state.model).toBe('2025-09-16 12:00:00')

      await scrollTimeTo('06:00:00')
      expect(state.model).toBe('2025-09-16 10:30:00')

      await scrollTimeTo('18:00:00')
      expect(state.model).toBe('2025-09-16 20:00:00')
    })

    it('should read the limits as written when there is no timezone', async () => {
      const { state, scrollTimeTo } = await mountPicker({
        model: '2025-09-16 15:00:00',
        max: '2025-09-16T20:00',
        user: 'America/Sao_Paulo',
        withoutTimezone: true
      })

      await scrollTimeTo('21:00:00')

      expect(state.model).toBe('2025-09-16 20:00:00')
    })

    it('should allow any time on the limit days when the limits have no time in another timezone', async () => {
      const { state, scrollTimeTo } = await mountPicker({
        model: '2025-09-16 10:00:00',
        min: '2025-09-16T00:00',
        user: 'Europe/Amsterdam'
      })

      await scrollTimeTo('01:00:00')

      expect(state.model).toBe('2025-09-15 23:00:00')
    })

    it('should allow any time on the max day when the max has no time', async () => {
      const { state, pick } = await mountPicker({ model: '2025-09-18 15:00:00', max: '2025-09-20T00:00' })

      await pick('2025-09-20')

      expect(state.model).toBe('2025-09-20 15:00:00')
    })
  })
})
