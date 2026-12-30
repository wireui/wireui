import dialog, { ParsedDialog } from '@/components/dialog'

describe('Testing the dialog component', () => {
  it('should render the title and description as text', () => {
    const payload = '<img src=x onerror=alert(1)>'

    const component = dialog({ id: 'dialog' })
    component.$nextTick = () => null
    component.$refs = Object.assign(component.$refs, {
      title: document.createElement('h3'),
      description: document.createElement('p')
    })

    component.processDialog({ title: payload, description: payload } as ParsedDialog)

    expect(component.$refs.title.textContent).toBe(payload)
    expect(component.$refs.title.childElementCount).toBe(0)
    expect(component.$refs.description.textContent).toBe(payload)
    expect(component.$refs.description.childElementCount).toBe(0)
  })
})
