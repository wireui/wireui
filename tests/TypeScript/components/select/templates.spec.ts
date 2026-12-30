import Select from '@/components/select'
import { templates } from '@/components/select/templates'
import { Option } from '@/components/select/types'

describe('Testing the select option templates', () => {
  const payload = '<img src=x onerror=alert(1)>'
  const escapedPayload = '&lt;img src=x onerror=alert(1)&gt;'

  const option: Option = {
    value: 1,
    label: payload,
    description: payload,
    src: 'x" onerror="alert(1)',
  }

  it('should escape the label and description in the default option', () => {
    const html = templates.default().render(option)

    expect(html).not.toContain(payload)
    expect(html.split(escapedPayload)).toHaveLength(3)
  })

  it('should escape the label in the default selected option', () => {
    const html = templates.default().renderSelected!(option)

    expect(html).toBe(`<span>${escapedPayload}</span>`)
  })

  it('should escape the label, description and image source in the user option', () => {
    const html = templates['user-option']({}).render(option)

    expect(html).not.toContain(payload)
    expect(html).not.toContain('onerror="alert(1)"')
    expect(html).toContain('src="x&quot; onerror=&quot;alert(1)"')
    expect(html.split(escapedPayload)).toHaveLength(3)
  })

  it('should escape the label and image source in the user selected option', () => {
    const html = templates['user-option']({}).renderSelected!(option)

    expect(html).not.toContain(payload)
    expect(html).toContain('src="x&quot; onerror=&quot;alert(1)"')
    expect(html).toContain(`<span>${escapedPayload}</span>`)
  })

  it('should escape the selected label when the template cannot render a selected option', () => {
    const component = new Select()
    component.config.template = { render: () => '' }
    component.selected = option

    const text = component.getSelectedDisplayText()

    expect(text).toBe(escapedPayload)
  })

  it('should not render the html field of the application data', () => {
    const component = new Select()
    component.config.optionLabel = 'name'
    component.config.optionValue = 'id'

    const option = component.mapOption({ id: 1, name: 'Safe', html: payload })
    component.selected = option

    expect(component.renderOption(option)).not.toContain(payload)
    expect(component.getSelectedDisplayText()).toBe('<span>Safe</span>')
  })
})
