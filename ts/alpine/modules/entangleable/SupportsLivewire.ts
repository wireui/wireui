import { WireModel } from '@/components/alpine'
import debounce from '@/utils/debounce'
import { isEmpty } from '@/utils/helpers'
import throttle from '@/utils/throttle'
import { Entangleable } from './index'

export default class SupportsLivewire {
  private livewire: any

  private toLivewireCallback: CallableFunction|null = null

  private fromLivewireCallback: CallableFunction|null = null

  private isReceiving = false

  constructor (
    private entangleable: Entangleable<any>,
    private wireModel: WireModel,
    preventInitialFill = false
  ) {
    this.entangleable = entangleable
    this.wireModel = wireModel
    this.livewire = window.Livewire.find(wireModel.livewireId)

    this.init()

    if (!preventInitialFill && isEmpty(this.entangleable.get())) {
      this.fillValueFromLivewire()
    }
  }

  private init () {
    this.livewire.watch(this.wireModel.name, (value: any) => {
      let entangleableValue = this.entangleable.get()

      if (this.toLivewireCallback) {
        entangleableValue = this.toLivewireCallback(entangleableValue)
      }

      if (JSON.stringify(entangleableValue) === JSON.stringify(value)) return

      if (this.fromLivewireCallback) {
        value = this.fromLivewireCallback(value)
      }

      this.receive(value)
    })

    this.entangleable.onClear(() => {
      this.livewire.$set(this.wireModel.name, null)
    })

    const IN_LIVE = true

    const modifiers = this.wireModel.modifiers

    const hasModifiers = modifiers.blur || modifiers.debounce.exists || modifiers.throttle.exists

    if (!hasModifiers) {
      this.watchComponent((value: any) => {
        this.set(value, this.wireModel.modifiers.live)
      })
    }

    if (modifiers.blur) {
      this.entangleable.onBlur((value: any) => this.set(value, IN_LIVE))
    }

    if (modifiers.debounce.exists) {
      this.watchComponent(debounce(
        (value: any) => this.set(value, IN_LIVE),
        modifiers.debounce.delay
      ))
    }

    if (modifiers.throttle.exists) {
      this.watchComponent(throttle(
        (value: any) => this.set(value, IN_LIVE),
        modifiers.throttle.delay
      ))
    }
  }

  private receive (value: any): void {
    this.isReceiving = true

    try {
      this.entangleable.set(value)
    } finally {
      this.isReceiving = false
    }
  }

  private watchComponent (callback: CallableFunction): void {
    this.entangleable.watch((value: any) => {
      if (!this.isReceiving) callback(value)
    })
  }

  set (value: any, isLive: boolean): this {
    if (this.toLivewireCallback) {
      value = this.toLivewireCallback(value)
    }

    if (JSON.stringify(this.livewire.get(this.wireModel.name)) === JSON.stringify(value)) return this

    this.livewire.$set(this.wireModel.name, value, isLive)

    return this
  }

  toLivewire (callback: CallableFunction): this {
    this.toLivewireCallback = callback

    return this
  }

  fromLivewire (callback: CallableFunction): this {
    this.fromLivewireCallback = callback

    return this
  }

  fillValueFromLivewire () {
    let value = this.livewire.get(this.wireModel.name)

    if (this.fromLivewireCallback) {
      value = this.fromLivewireCallback(value)
    }

    if (isEmpty(value)) return

    this.entangleable.set(value)
  }
}
