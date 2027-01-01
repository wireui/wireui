import { Position } from '@/alpine/modules/Positionable'
import Dropdown from '@/components/Dropdown'
import uuid from '@/utils/uuid'

export default class Tooltip extends Dropdown {
  declare $props: {
    position: Position
    delay: number
  }

  private opening?: ReturnType<typeof setTimeout>

  init () {
    super.init()

    this.describeTrigger()

    this.$destroy(() => clearTimeout(this.opening))
  }

  open () {
    this.describeTrigger()

    clearTimeout(this.opening)

    this.opening = setTimeout(() => this.positionable.open(), this.$props.delay)
  }

  close () {
    clearTimeout(this.opening)

    this.positionable.close()
  }

  private describeTrigger () {
    this.$refs.popover.id ||= uuid()

    const trigger = this.$refs.triggerContainer
    const control = trigger.querySelector('a, button, input:not([type="hidden"]), select, textarea, [tabindex]')

    ;(control ?? trigger).setAttribute('aria-describedby', this.$refs.popover.id)
  }
}
