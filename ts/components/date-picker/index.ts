import FluentDate from '@/utils/date'
import { Focusable, Positionable, Entangleable } from '@/alpine/modules'
import { CalendarConfig, Day, Tab } from './interfaces'
import { AlpineComponent } from '@/components/alpine2'
import { AlpineModel, WireModel } from '@/components/alpine'
import {
  Events,
  MonthSelector,
  YearsSelector,
  Calendar,
  Rollback,
  Watchers,
} from '@/components/date-picker/features'

export default class DatetimePicker extends AlpineComponent {
  declare $refs: {
    popover: HTMLElement
    timesContainer: HTMLElement
    container: HTMLDivElement
    optionsContainer: HTMLDivElement
    rawInput: HTMLInputElement
  }

  declare $props: {
    config: {
      requiresConfirmation: boolean
      readonly: boolean
      disabled: boolean
    }
    timezone: {
      enabled: boolean
      server: string
      user: string|null
    }
    calendar: {
      range: boolean
      multiple: {
        enabled: boolean
        max: number
      }
      weekDays: string[]
      startOfWeek: number
      monthNames: string[]
      min: string|null
      max: string|null
      allowedDates: string[]|string[][]
      disabled: {
        years: number[]|number[][]
        months: number[]
        weekdays: number[]
        dates: string[]|string[][]
        pastDates: boolean|string
      }
    }
    timePicker: {
      enabled: boolean
      interval: number
      is12H: boolean
      min: string|number
      max: string|number
    }
    input: {
      parseFormat: string
      displayFormat: string|null
    }
    wireModel: WireModel
    alpineModel: AlpineModel
  }

  localTimezone: string = FluentDate.getLocalTimezone()

  calendar: CalendarConfig = {
    dates: [],
    years: [],
    month: FluentDate.now().getMonth(),
    year: FluentDate.now().getYear(),
  }

  declare features: {
    monthSelector: MonthSelector
    yearsSelector: YearsSelector
    calendar: Calendar
    rollback: Rollback
    watchers: Watchers
  }

  tab: Tab = 'calendar'

  $events = new Events()

  positionable = new Positionable()

  focusable = new Focusable()

  entangleable = new Entangleable<FluentDate|FluentDate[]>()

  time: string|null = null

  rangeStart: FluentDate|null = null

  get hasManyDates (): boolean {
    return this.$props.calendar.multiple.enabled || this.$props.calendar.range
  }

  get dateFormat (): string {
    if (this.$props.input.parseFormat) {
      return this.$props.input.parseFormat
    }

    if (this.hasManyDates) {
      return 'YYYY-MM-DD'
    }

    return this.$props.timePicker.enabled
      ? 'YYYY-MM-DD HH:mm:ss'
      : 'YYYY-MM-DD'
  }

  get isDateOnly (): boolean {
    const formatWithoutLiterals = this.dateFormat.replace(/\[[^\]]*]/g, '')

    return !/[HhKkXx]|LT|L{3,4}|l{3,4}/.test(formatWithoutLiterals)
  }

  get selectedDates (): FluentDate[] {
    if (this.hasManyDates) {
      const dates = this.entangleable.get() ?? []

      if (Array.isArray(dates)) {
        return dates
      }
    }

    return []
  }

  get selected (): FluentDate|null {
    const date = this.entangleable.get()

    return date instanceof FluentDate
      ? date
      : null
  }

  get selectedRawValue (): string {
    if (this.$props.calendar.range) {
      const [start, end] = this.selectedDates.map(date => date.format(this.dateFormat))

      return start ? JSON.stringify({ start, end }) : ''
    }

    if (this.$props.calendar.multiple.enabled) {
      return JSON.stringify(this.selectedDates.map(date => date.format(this.dateFormat)))
    }

    return this.selected?.format(this.dateFormat) ?? ''
  }

  get localeDateConfig (): Intl.DateTimeFormatOptions {
    const config: Intl.DateTimeFormatOptions = {
      year: 'numeric',
      month: 'numeric',
      day: 'numeric',
      timeZone: this.localTimezone,
    }

    if (this.$props.timePicker.enabled) {
      config.hour = 'numeric'
      config.minute = 'numeric'
    }

    return config
  }

  get display (): string|null {
    if (this.$props.calendar.range) {
      const [start, end] = this.rangeStart ? [this.rangeStart] : this.selectedDates

      return start ? `${this.displayDate(start)} – ${end ? this.displayDate(end) : '…'}` : null
    }

    if (this.$props.calendar.multiple.enabled) {
      return this.selectedDates.length ? ' ' : null
    }

    return this.selected ? this.displayDate(this.selected) : null
  }

  get selectedDatesDisplay (): string[] {
    const config: Intl.DateTimeFormatOptions = {
      year: undefined,
      month: undefined,
      day: 'numeric',
      timeZone: this.localTimezone,
    }

    const hasMultipleYears = new Set(this.selectedDates.map(date => date.getYear())).size > 1
    const hasMultipleMonths = new Set(this.selectedDates.map(date => date.getMonth())).size > 1

    if (hasMultipleYears) {
      config.year = 'numeric'
      config.month = 'numeric'
    }

    if (hasMultipleMonths) {
      config.month = 'numeric'
    }

    return this.selectedDates.map(date => {
      return date.getNativeDate().toLocaleString(navigator.language, config)
    })
  }

  get weekDays (): string[] {
    const weekDays = this.$props.calendar.weekDays
    const startOfWeek = this.$props.calendar.startOfWeek

    if (startOfWeek === 0) {
      return this.$props.calendar.weekDays
    }

    return weekDays.slice(startOfWeek).concat(weekDays.slice(0, startOfWeek))
  }

  private displayDate (date: FluentDate): string {
    return this.$props.input.displayFormat
      ? date.format(this.$props.input.displayFormat)
      : date.getNativeDate().toLocaleString(navigator.language, this.localeDateConfig)
  }

  get isMaxMultipleReached () {
    return this.$props.calendar.multiple.enabled
      && this.$props.calendar.multiple.max > 0
      && this.selectedDates.length >= this.$props.calendar.multiple.max
  }

  init () {
    if (this.$props.timezone.user) {
      FluentDate.setLocalTimezone(this.$props.timezone.user)
      this.localTimezone = this.$props.timezone.user
    }

    this.positionable
      .start(this, this.$refs.container, this.$refs.popover)
      .position('bottom')

    this.positionable.watch(state => {
      this.$events.dispatch('popover', state)

      if (state) {
        this.tab = 'calendar'
      } else {
        this.rangeStart = null
      }
    })

    this.focusable.start(this.$refs.optionsContainer, 'button, input')

    this.setup()
  }

  setup () {
    this.features = {
      monthSelector: new MonthSelector(this),
      yearsSelector: new YearsSelector(this),
      calendar: new Calendar(this),
      rollback: new Rollback(this),
      watchers: new Watchers(this),
    }
  }

  clear () {
    this.rangeStart = null

    this.$props.calendar.range
      ? this.entangleable.set([], { force: true, triggerBlur: true })
      : this.entangleable.clear()

    this.$events.dispatch('clear')
  }

  cancel () {
    this.$events.dispatch('cancel')

    this.positionable.close()
  }

  toggleTab (tab: Tab) {
    if (this.tab === tab) {
      return (this.tab = 'calendar')
    }

    this.tab = tab
  }

  selectDay (day: Day) {
    this.releaseActiveElementBlur()

    if (this.$props.calendar.range) {
      return this.selectRangeDay(day)
    }

    if (this.$props.calendar.multiple.enabled) {
      return this.toggleSelectedDay(day)
    }

    const date = new FluentDate(day.date)

    if (this.$props.timePicker.enabled) {
      if (this.selected) {
        this.time = this.selected.getTime()

        date.setTime(this.time)
      }

      this.keepTimeWithinLimits(date)
    }

    this.entangleable.set(date, { triggerBlur: true })
    this.calendar.year = day.year
    this.calendar.month = day.month

    this.$events.dispatch('selected::day', day)

    if (this.$props.timePicker.enabled) {
      return this.tab = 'time-picker'
    }

    if (!this.$props.config.requiresConfirmation) {
      this.positionable.close()
    }
  }

  private selectRangeDay (day: Day) {
    const date = new FluentDate(day.date)

    if (!this.rangeStart) {
      this.rangeStart = date

      return this.$events.dispatch('selected::day', day)
    }

    const range = date.isBefore(this.rangeStart) ? [date, this.rangeStart] : [this.rangeStart, date]

    this.rangeStart = null
    this.entangleable.set(range, { force: true, triggerBlur: true })
    this.$events.dispatch('selected::day', day)

    if (!this.$props.config.requiresConfirmation) {
      this.positionable.close()
    }
  }

  private toggleSelectedDay (day: Day) {
    const dates = [...this.selectedDates]
    const date = new FluentDate(day.date)
    const index = dates.findIndex(selected => selected.isSame(date, 'date'))
    const shouldSelect = index === -1 && !this.isMaxMultipleReached
    const shouldRemove = index !== -1

    if (shouldSelect) {
      dates.push(date)
    }

    if (shouldRemove) {
      dates.splice(index, 1)
    }

    this.entangleable.set(dates, { force: true, triggerBlur: true })

    this.$events.dispatch('selected::day', day)
  }

  get convertsTimezone (): boolean {
    return this.$props.timezone.enabled && !this.isDateOnly
  }

  keepTimeWithinLimits (date: FluentDate): void {
    const min = this.parseTimeLimit(this.$props.calendar.min)
    const max = this.parseTimeLimit(this.$props.calendar.max)

    if (min && date.isSame(min, 'day') && date.isBefore(min)) {
      date.setTime(min.getTime())
    }

    if (max && date.isSame(max, 'day') && date.isAfter(max)) {
      date.setTime(max.getTime())
    }
  }

  private parseTimeLimit (limit: string|null): FluentDate|null {
    const isWholeDay = limit?.endsWith('T00:00')

    if (!limit || isWholeDay) return null

    return this.convertsTimezone
      ? new FluentDate(limit, this.$props.timezone.server).setTimezone(this.localTimezone)
      : new FluentDate(limit, this.localTimezone)
  }

  removeSelectedDate (index: number) {
    this.releaseActiveElementBlur()

    const dates = this.entangleable.get() as FluentDate[]

    dates.splice(index, 1)

    this.entangleable.set(dates, { force: true, triggerBlur: true })
  }

  selectMonth (month: number) {
    this.calendar.month = month

    this.tab = 'calendar'

    this.$events.dispatch('selected::month', this.calendar.year, month)
  }

  selectYear (year: number) {
    this.calendar.year = year

    this.tab = 'calendar'

    this.$events.dispatch('selected::year', year)
  }

  previous () {
    this.$events.dispatch('previous')
  }

  next () {
    this.$events.dispatch('next')
  }

  goToday () {
    const now = FluentDate.now()

    this.calendar.year = now.getYear()
    this.calendar.month = now.getMonth()

    this.tab = 'calendar'

    this.$events.dispatch('selected::month', now.getYear(), now.getMonth())
  }

  shouldShowFooter () {
    return this.$props.config.requiresConfirmation
      || this.$props.calendar.multiple.enabled
  }

  fluentDateToDay (date: FluentDate): Day {
    return {
      date: date.toDateString(),
      year: date.getYear(),
      month: date.getMonth(),
      number: date.getDay(),
      isDisabled: this.isDisabled(date),
      isToday: date.isToday(),
      isSelected: this.isSelected(date),
      isInRange: this.isInRange(date),
      isSelectedMonth: date.getMonth() === this.calendar.month,
    }
  }

  releaseActiveElementBlur (): void {
    if (document.activeElement) {
      (document.activeElement as HTMLElement).blur()
    }
  }

  isInRange (day: FluentDate): boolean {
    if (!this.$props.calendar.range || this.rangeStart) return false

    const [start, end] = this.selectedDates

    return Boolean(start && end) && day.isBetween(start, end)
  }

  isSelected (day: FluentDate): boolean {
    if (this.rangeStart) {
      return this.rangeStart.isSame(day, 'day')
    }

    if (this.hasManyDates) {
      return this.selectedDates.some(date => date.isSame(day, 'day'))
    }

    return Boolean(this.selected?.isSame(day, 'day'))
  }

  isDisabled (day: FluentDate): boolean {
    const allowedDates = this.$props.calendar.allowedDates

    if (allowedDates.length) {
      return !allowedDates.some((date: string|string[]) => {
        if (date instanceof Array) {
          return day.isBetween(date[0], date[1])
        }

        return day.isSame(date, 'day')
      })
    }

    const disabled = this.$props.calendar.disabled

    if (disabled.pastDates) {
      if (typeof disabled.pastDates === 'boolean') {
        return day.isBefore(FluentDate.now(), 'day')
      }

      return day.isSameOrBefore(disabled.pastDates, 'day')
    }

    if (disabled.dates.length) {
      return disabled.dates.some((date: string|string[]) => {
        if (date instanceof Array) {
          return day.isBetween(date[0], date[1])
        }

        return day.isSame(date, 'day')
      })
    }

    if (disabled.months.length) {
      return disabled.months.includes(day.getRealMonth())
    }

    if (disabled.years.length) {
      return disabled.years.some((year: number|number[]) => {
        if (year instanceof Array) {
          return day.getYear() >= year[0] && day.getYear() <= year[1]
        }

        return day.getYear() === year
      })
    }

    if (disabled.weekdays.length && disabled.weekdays.includes(day.getDayOfWeek())) {
      return true
    }

    const { min, max } = this.$props.calendar

    if (min && max) return !day.isBetween(min, max)
    if (min) return day.isBefore(min, 'day')
    if (max) return day.isAfter(max, 'day')

    return false
  }
}
