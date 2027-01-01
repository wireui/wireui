import { Draggable } from '@/components/TimeSelector/Draggable'

export class MouseSupport {
  constructor (private draggable: Draggable) {
    this.mouseDown = this.mouseDown.bind(this)
    this.mouseMove = this.mouseMove.bind(this)
    this.mouseUp = this.mouseUp.bind(this)

    this.draggable.container.addEventListener('mousedown', this.mouseDown)

    this.draggable.onDestroy(() => {
      this.draggable.container.removeEventListener('mousedown', this.mouseDown)
    })
  }

  private mouseDown (event: MouseEvent): void {
    event.preventDefault()

    this.draggable.fireStart({
      initial: event.clientY,
      clientY: event.clientY,
      current: this.draggable.position.current
    })

    window.addEventListener('mousemove', this.mouseMove)
    window.addEventListener('mouseup', this.mouseUp)

    this.draggable.onStop(() => {
      window.removeEventListener('mousemove', this.mouseMove)
      window.removeEventListener('mouseup', this.mouseUp)
    })
  }

  private mouseMove (event: MouseEvent): void {
    event.preventDefault()

    this.draggable.fireDragging({
      initial: this.draggable.position.initial,
      clientY: event.clientY,
      current: this.makeRelativePosition(event)
    })
  }

  private mouseUp (event: MouseEvent): void {
    event.preventDefault()

    this.draggable.fireStop({
      current: this.makeRelativePosition(event),
      clientY: event.clientY,
      initial: 0
    })

    if (!this.draggable.container.contains(event.target as Node)) this.ignoreNextClick()
  }

  // WHY: the browser sends a click to the page when a drag ends outside, and the popover closes on it
  private ignoreNextClick (): void {
    const ignore = (event: MouseEvent) => event.stopPropagation()

    window.addEventListener('click', ignore, { capture: true, once: true })
    setTimeout(() => window.removeEventListener('click', ignore, { capture: true }))
  }

  private makeRelativePosition (event: MouseEvent) {
    return event.clientY - this.draggable.position.initial
  }
}
