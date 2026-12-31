import Tooltip from '@/components/Tooltip'

const mountTooltip = (trigger: string, delay = 0) => {
  const tooltip = new Tooltip()
  const triggerContainer = document.createElement('div')

  triggerContainer.innerHTML = trigger

  tooltip.$root = document.createElement('div')
  tooltip.$watch = jest.fn()
  tooltip.$props = { position: 'top', delay }
  tooltip.$refs = { triggerContainer, popover: document.createElement('div') }
  tooltip.init()

  return { tooltip, triggerContainer }
}

describe('Testing the tooltip component', () => {
  beforeEach(() => jest.useFakeTimers())
  afterEach(() => jest.useRealTimers())

  it('should describe the control inside the trigger', () => {
    const { tooltip, triggerContainer } = mountTooltip('<span><button>Save</button></span>')

    expect(tooltip.$refs.popover.id).not.toBe('')
    expect(triggerContainer.querySelector('button')?.getAttribute('aria-describedby')).toBe(tooltip.$refs.popover.id)
  })

  it('should describe the trigger when it has no control', () => {
    const { tooltip, triggerContainer } = mountTooltip('Text')

    expect(triggerContainer.getAttribute('aria-describedby')).toBe(tooltip.$refs.popover.id)
  })

  it('should describe the control again after livewire replaces the attributes', () => {
    const { tooltip, triggerContainer } = mountTooltip('<button>Save</button>')

    tooltip.$refs.popover.removeAttribute('id')
    triggerContainer.innerHTML = '<button>Save</button>'
    tooltip.open()

    expect(tooltip.$refs.popover.id).not.toBe('')
    expect(triggerContainer.querySelector('button')?.getAttribute('aria-describedby')).toBe(tooltip.$refs.popover.id)
  })

  it('should open after the delay', () => {
    const { tooltip } = mountTooltip('Text', 300)

    tooltip.open()

    jest.advanceTimersByTime(299)
    expect(tooltip.positionable.isOpen()).toBeFalse()

    jest.advanceTimersByTime(1)
    expect(tooltip.positionable.isOpen()).toBeTrue()
  })

  it('should not open when the pointer leaves before the delay', () => {
    const { tooltip } = mountTooltip('Text', 300)

    tooltip.open()
    tooltip.close()
    jest.runAllTimers()

    expect(tooltip.positionable.isOpen()).toBeFalse()
  })

  it('should not open after it is destroyed', () => {
    const { tooltip } = mountTooltip('Text', 300)

    tooltip.open()
    tooltip.destroy()
    jest.runAllTimers()

    expect(tooltip.positionable.isOpen()).toBeFalse()
  })
})
