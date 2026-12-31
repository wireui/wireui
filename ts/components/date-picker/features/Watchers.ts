import Feature from '@/components/date-picker/features/Feature'
import FluentDate from '@/utils/date'
import { SupportsAlpine, SupportsLivewire } from '@/alpine/modules/entangleable'
import { isNotEmpty, jsonParse } from '@/utils/helpers'

type ModelValue = string|string[]|{ start: string|null, end: string|null }|null

export default class Watchers extends Feature {
  init (): void {
    this.component.$watch('time', (time: string|null) => {
      const selected = this.component.selected

      if (selected?.getTime() === time) return

      if (selected) {
        selected.setTime(time ?? '00:00:00')
        this.component.keepTimeWithinLimits(selected)
      }

      this.component.entangleable.runSetCallbacks()
    })

    this.component.entangleable.watch(date => {
      if (this.component.$props.timePicker.enabled && this.component.selected) {
        this.component.time = this.component.selected?.getTime() ?? null
      }

      if (!date) {
        const emptyValue = this.component.hasManyDates ? [] : null

        return this.$events.dispatch('clear', emptyValue)
      }

      this.component.calendar.dates.forEach(day => {
        const date = new FluentDate(day.date)

        day.isSelected = this.component.isSelected(date)
        day.isInRange = this.component.isInRange(date)
      })

      if (isNotEmpty(date)) {
        const selected = date instanceof FluentDate ? date : date[0]

        this.component.calendar.month = selected.getMonth()
        this.component.calendar.year = selected.getYear()

        this.$events.dispatch(
          'selected::month',
          this.component.calendar.year,
          this.component.calendar.month,
        )
      }
    })

    const preventInitialFill = true

    if (this.component.$props.wireModel.exists) {
      new SupportsLivewire(this.component.entangleable, this.component.$props.wireModel, preventInitialFill)
        .toLivewire((value: FluentDate|FluentDate[]|null) => this.fromComponent(value))
        .fromLivewire((value: ModelValue) => this.toComponent(value))
        .fillValueFromLivewire()
    }

    if (this.component.$props.alpineModel.exists) {
      new SupportsAlpine(this.component.$root, this.component.entangleable, this.component.$props.alpineModel, preventInitialFill)
        .toAlpine((value: FluentDate|FluentDate[]|null) => this.fromComponent(value))
        .fromAlpine((value: ModelValue) => this.toComponent(value))
        .fillValueFromAlpine()
    }

    this.fillFromRawInput()
  }

  private fillFromRawInput (): void {
    const value = this.component.$refs.rawInput.value

    if (isNotEmpty(value)) {
      const date = this.toComponent(value)
      this.component.entangleable.set(date)
    }
  }

  toComponent (value: ModelValue): FluentDate|FluentDate[]|null {
    if (this.component.$props.calendar.range) {
      return this.parseRange(value)
    }

    if (this.component.$props.calendar.multiple.enabled) {
      return Array.isArray(value)
        ? value.map(date => new FluentDate(date, this.component.localTimezone, this.component.dateFormat))
        : []
    }

    return typeof value === 'string' && isNotEmpty(value)
      ? this.parseDate(value)
      : null
  }

  fromComponent (value: FluentDate|FluentDate[]|null): ModelValue {
    if (this.component.$props.calendar.range) {
      const [start = null, end = null] = Array.isArray(value) ? value.map(date => this.formatDate(date)) : []

      return { start, end }
    }

    if (this.component.$props.calendar.multiple.enabled) {
      return Array.isArray(value)
        ? value.map(date => date.format(this.component.dateFormat))
        : []
    }

    return value instanceof FluentDate
      ? this.formatDate(value)
      : null
  }

  private parseRange (value: any): FluentDate[]|null {
    const range = typeof value === 'string' ? jsonParse(value) : value

    return range?.start && range?.end
      ? [this.parseDate(range.start), this.parseDate(range.end)]
      : null
  }

  private parseDate (value: string): FluentDate {
    const { dateFormat, localTimezone, $props } = this.component

    if (this.component.isDateOnly && this.isInstant(value)) {
      value = new FluentDate(new Date(value), $props.timezone.server).format(dateFormat)
    }

    return this.component.convertsTimezone
      ? new FluentDate(value, $props.timezone.server, dateFormat).setTimezone(localTimezone)
      : new FluentDate(value, localTimezone, dateFormat)
  }

  private formatDate (date: FluentDate): string {
    return this.component.convertsTimezone
      ? date.format(this.component.dateFormat, this.component.$props.timezone.server)
      : date.format(this.component.dateFormat)
  }

  private isInstant (value: string): boolean {
    return /\d:\d{2}.*(?:Z|[+-]\d{2}:?\d{2})$/.test(value)
  }
}
