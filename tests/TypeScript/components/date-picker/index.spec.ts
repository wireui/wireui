import DatetimePicker from '@/components/date-picker'
import { Day } from '@/components/date-picker/interfaces'
import dataGet from '@/utils/dataGet'
import FluentDate from '@/utils/date'
import { AlpineMock, sleep } from '@tests/helpers'
import Alpine from 'alpinejs'

type Options = {
  model?: any
  multiple?: boolean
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

  window.Livewire = {
    find: () => ({
      watch: jest.fn(),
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
    config: { requiresConfirmation: false, readonly: false, disabled: false },
    timezone: {
      enabled: !options.withoutTimezone,
      server: options.server ?? 'UTC',
      user: options.user ?? 'UTC'
    },
    calendar: {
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
      enabled: !options.withoutTime && !options.multiple,
      interval: 1,
      is12H: true,
      min: 0,
      max: 24
    },
    input: { parseFormat: options.parseFormat ?? '', displayFormat: null },
    wireModel: { exists: true, livewireId: 'id', name: 'model', modifiers: noModifiers },
    alpineModel: { exists: false, name: '', modifiers: noModifiers }
  }

  picker.init()

  await flushWatchers()

  return {
    picker,
    state,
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

    it('should add and remove dates', async () => {
      const { state, pick } = await mountPicker({ model: ['2025-08-10'], multiple: true })

      await pick('2025-08-12')
      expect(state.model).toEqual(['2025-08-10', '2025-08-12'])

      await pick('2025-08-10')
      expect(state.model).toEqual(['2025-08-12'])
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
