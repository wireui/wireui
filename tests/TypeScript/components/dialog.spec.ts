import dialog, { ParsedDialog } from '@/components/dialog'
import { WireuiMock } from '@tests/helpers'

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

  it.each([
    ['', ['/wireui/icons/outline/check', '/wireui/button?label=Save']],
    ['/shop', ['/shop/wireui/icons/outline/check', '/shop/wireui/button?label=Save']]
  ])('should load the icon and the buttons from the base path "%s"', (basePath, urls) => {
    const fetch = jest.fn().mockReturnValue(new Promise(() => null))
    window.fetch = fetch
    window.Wireui = { ...WireuiMock, basePath }

    const component = dialog({ id: 'dialog' })
    component.fillDialogIcon({ name: 'check' } as any)
    component.createButton({ label: 'Save' } as any, 'accept')

    expect(fetch.mock.calls.map(([url]) => url)).toEqual(urls)
  })
})
