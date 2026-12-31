import DatetimePicker from '@/components/date-picker'
import { Day } from '@/components/date-picker/interfaces'
import FluentDate from '@/utils/date'
import { AlpineMock } from '@tests/helpers'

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

const mountPicker = (options: Options = {}) => {
  const state = { model: options.model ?? null }
  const watchers: { [name: string]: CallableFunction } = {}

  window.Livewire = {
    find: () => ({
      watch: jest.fn(),
      get: () => state.model,
      $set: (_name: string, value: any) => (state.model = value)
    })
  } as any

  const picker = new DatetimePicker()

  picker.$watch = (name, callback) => (watchers[name] = callback)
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

  return {
    picker,
    state,
    pick: (date: string) => {
      const day = new FluentDate(date)

      picker.selectDay({ date, year: day.getYear(), month: day.getMonth() } as Day)
    },
    scrollTimeTo: (time: string) => {
      picker.time = time
      watchers.time(time)
    }
  }
}

describe('Testing the datetime picker component', () => {
  window.Alpine = AlpineMock

  afterEach(() => (FluentDate.localTimezone = null))

  describe('multiple dates', () => {
    it.each([[null], [[]]])('should select the first date when the model starts as %j', model => {
      const { state, pick } = mountPicker({ model, multiple: true })

      pick('2025-08-10')

      expect(state.model).toEqual(['2025-08-10'])
    })

    it('should add and remove dates', () => {
      const { state, pick } = mountPicker({ model: ['2025-08-10'], multiple: true })

      pick('2025-08-12')
      expect(state.model).toEqual(['2025-08-10', '2025-08-12'])

      pick('2025-08-10')
      expect(state.model).toEqual(['2025-08-12'])
    })
  })

  describe('dates without time', () => {
    it.each([
      ['UTC', 'Europe/Amsterdam'],
      ['UTC', 'America/Sao_Paulo'],
      ['Asia/Tokyo', 'America/Sao_Paulo']
    ])('should save the picked day with the server in %s and the user in %s', (server, user) => {
      const { state, pick } = mountPicker({ withoutTime: true, server, user })

      pick('2025-08-20')

      expect(state.model).toBe('2025-08-20')
    })

    it.each([
      ['UTC', 'Europe/Amsterdam'],
      ['UTC', 'America/Sao_Paulo'],
      ['Asia/Tokyo', 'America/Sao_Paulo']
    ])('should show the saved day with the server in %s and the user in %s', (server, user) => {
      const { picker } = mountPicker({ model: '2025-08-20', withoutTime: true, server, user })

      expect(picker.selected?.toDateString()).toBe('2025-08-20')
    })

    it.each([
      ['2025-09-29T22:00:00.000000Z', false],
      ['2025-09-29T22:00:00.000000Z', true],
      ['2025-09-30T00:00:00+02:00', false]
    ])('should show the server day of the instant %s when without timezone is %s', (model, withoutTimezone) => {
      const { picker } = mountPicker({
        model,
        withoutTimezone,
        withoutTime: true,
        server: 'Europe/Berlin',
        user: 'America/Sao_Paulo'
      })

      expect(picker.selected?.toDateString()).toBe('2025-09-30')
    })

    it('should not read a day-first date as an instant', () => {
      const { state, picker, pick } = mountPicker({
        model: '10-08-2025',
        withoutTime: true,
        parseFormat: 'DD-MM-YYYY',
        user: 'America/Sao_Paulo'
      })

      expect(picker.selected?.toDateString()).toBe('2025-08-10')

      pick('2025-08-20')

      expect(state.model).toBe('20-08-2025')
    })

    it('should keep converting the timezone when the format has a time', () => {
      const { state, picker, pick } = mountPicker({
        model: '2025-08-09 22:00:00',
        withoutTime: true,
        parseFormat: 'YYYY-MM-DD HH:mm:ss',
        user: 'Europe/Amsterdam'
      })

      expect(picker.selected?.toDateString()).toBe('2025-08-10')

      pick('2025-08-20')

      expect(state.model).toBe('2025-08-19 22:00:00')
    })
  })

  describe('time limits', () => {
    it('should lower the time when moving to the max day', () => {
      const { state, pick } = mountPicker({ model: '2025-09-18 15:00:00', max: '2025-09-20T13:00' })

      pick('2025-09-20')

      expect(state.model).toBe('2025-09-20 13:00:00')
    })

    it('should raise the time when moving to the min day', () => {
      const { state, pick } = mountPicker({ model: '2025-09-18 08:00:00', min: '2025-09-16T10:30' })

      pick('2025-09-16')

      expect(state.model).toBe('2025-09-16 10:30:00')
    })

    it('should start at the min time when the first pick is the min day', () => {
      const { state, pick } = mountPicker({ min: '2025-09-16T10:30' })

      pick('2025-09-16')

      expect(state.model).toBe('2025-09-16 10:30:00')
    })

    it('should not scroll the time past the max', () => {
      const { state, picker, scrollTimeTo } = mountPicker({ model: '2025-09-20 12:00:00', max: '2025-09-20T13:00' })

      scrollTimeTo('18:00:00')

      expect(state.model).toBe('2025-09-20 13:00:00')
      expect(picker.time).toBe('13:00:00')
    })

    it('should keep the time on the days between the limits', () => {
      const { state, pick } = mountPicker({
        model: '2025-09-18 15:00:00',
        min: '2025-09-16T20:00',
        max: '2025-09-20T13:00'
      })

      pick('2025-09-19')

      expect(state.model).toBe('2025-09-19 15:00:00')
    })

    it('should allow any time on the max day when the max has no time', () => {
      const { state, pick } = mountPicker({ model: '2025-09-18 15:00:00', max: '2025-09-20T00:00' })

      pick('2025-09-20')

      expect(state.model).toBe('2025-09-20 15:00:00')
    })
  })
})
