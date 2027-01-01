import { AlpineComponent } from '@/components/alpine2'

export default class FileUpload extends AlpineComponent {
  declare $refs: {
    input: HTMLInputElement
  }

  declare $props: {
    model: string
  }

  isDragging = false

  isUploading = false

  progress = 0

  start (): void {
    this.progress = 0
    this.isUploading = true
  }

  advance (event: CustomEvent<{ progress: number }>): void {
    this.progress = event.detail.progress
  }

  finish (): void {
    this.isUploading = false
  }

  leave (event: DragEvent): void {
    if (this.$root.contains(event.relatedTarget as Node|null)) return

    this.isDragging = false
  }

  drop (event: DragEvent): void {
    this.isDragging = false

    const { input } = this.$refs
    const files = Array.from(event.dataTransfer?.files ?? []).filter(file => this.isAccepted(file))

    if (input.disabled || files.length === 0) return

    const transfer = new DataTransfer()

    files
      .slice(0, input.multiple ? undefined : 1)
      .forEach(file => transfer.items.add(file))

    input.files = transfer.files
    input.dispatchEvent(new Event('change', { bubbles: true }))
  }

  remove (temporaryName: string): void {
    this.$wire.$removeUpload(this.$props.model, temporaryName)
  }

  private isAccepted (file: File): boolean {
    const types = this.$refs.input.accept.toLowerCase().split(',').map(type => type.trim()).filter(Boolean)

    if (types.length === 0) return true

    return types.some(type => {
      if (type.startsWith('.')) return file.name.toLowerCase().endsWith(type)
      if (type.endsWith('/*')) return file.type.startsWith(type.slice(0, -1))

      return file.type === type
    })
  }
}
