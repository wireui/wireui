import { Entangleable, SupportsAlpine, SupportsLivewire } from '@/alpine/modules/entangleable'
import { AlpineModel } from '@/components/alpine'
import { AlpineComponent } from '@/components/alpine2'
import { WireModel } from '@/livewire'
import { jsonParse } from '@/utils/helpers'

export default class Tags extends AlpineComponent {
  declare $refs: {
    input: HTMLInputElement
    rawInput: HTMLInputElement
  }

  declare $props: {
    max: number|null
    locked: boolean
    wireModel: WireModel
    alpineModel: AlpineModel
  }

  entangleable = new Entangleable<string[]>()

  get tags (): string[] {
    const tags = this.entangleable.get()

    return tags && typeof tags === 'object' ? Object.values(tags) : []
  }

  get rawValue (): string {
    return JSON.stringify(this.tags)
  }

  get isFull (): boolean {
    return this.$props.max !== null && this.tags.length >= this.$props.max
  }

  init (): void {
    if (this.$props.wireModel.exists) {
      new SupportsLivewire(this.entangleable, this.$props.wireModel)
    }

    if (this.$props.alpineModel.exists) {
      new SupportsAlpine(this.$root, this.entangleable, this.$props.alpineModel)
    }

    this.fillFromRawInput()
  }

  addTyped (event: KeyboardEvent): void {
    if (!this.$refs.input.value.trim()) return

    event.preventDefault()

    this.addPending()
  }

  addCompleted (): void {
    if (this.$refs.input.value.includes(',')) {
      this.addPending()
    }
  }

  addPending (): void {
    if (this.isFull) return

    this.add(this.$refs.input.value)

    this.$refs.input.value = ''
  }

  paste (event: ClipboardEvent): void {
    const text = event.clipboardData?.getData('text') ?? ''

    if (!/[,\n]/.test(text)) return

    event.preventDefault()

    this.add(text)
  }

  remove (index: number): void {
    this.update(this.tags.filter((_tag, position) => position !== index))
  }

  removeLast (): void {
    if (!this.$refs.input.value && this.tags.length) {
      this.remove(this.tags.length - 1)
    }
  }

  private add (text: string): void {
    const typed = text.split(/[,\n]/).map(tag => tag.trim()).filter(Boolean)
    const missing = [...new Set(typed)].filter(tag => !this.tags.includes(tag))

    if (missing.length && !this.isFull) {
      this.update([...this.tags, ...missing].slice(0, this.$props.max ?? undefined))
    }
  }

  private update (tags: string[]): void {
    if (this.$props.locked) return

    this.entangleable.set(tags, { triggerBlur: true })
  }

  private fillFromRawInput (): void {
    const tags = jsonParse(this.$refs.rawInput.value, null)

    if (Array.isArray(tags) && tags.length) {
      this.entangleable.set(tags)
    }
  }
}
