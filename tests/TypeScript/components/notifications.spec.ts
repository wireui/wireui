import notifications from '@/components/notifications'
import { WireuiMock } from '@tests/helpers'

const mountNotifications = (props: object = {}) => {
  const component = notifications()

  window.Wireui = WireuiMock
  component.$props = props
  component.$root = document.createElement('div')
  component.$root.setAttribute('x-props', '{}')
  component.$nextTick = (callback: CallableFunction) => callback()
  component.fillNotificationIcon = jest.fn()
  component.init()

  return component
}

describe('Testing the notifications component', () => {
  beforeEach(() => jest.useFakeTimers())
  afterEach(() => jest.useRealTimers())

  it.each([
    ['the script default', {}, {}, 8500],
    ['the component timeout', { timeout: 4000 }, {}, 4000],
    ['the notification timeout', { timeout: 4000 }, { timeout: 1000 }, 1000],
    ['no timeout', { timeout: false }, {}, false]
  ])('should use %s', (_name, props, options, timeout) => {
    const component = mountNotifications(props)

    component.addNotification({ options: { title: 'Saved', ...options } })

    expect(component.notifications[0].timeout).toBe(timeout)
  })

  it('should use the component timeout in a confirmation', () => {
    const component = mountNotifications({ timeout: 4000 })

    component.addConfirmNotification([{ options: { title: 'Sure?' } }])

    expect(component.notifications[0].timeout).toBe(4000)
  })

  it('should show the notifications of the session', () => {
    const component = mountNotifications({
      notification: { options: { title: '<b>Saved</b>' }, componentId: 'id' },
      confirmation: { options: { title: 'Sure?', accept: { label: 'Yes' } }, componentId: 'id' }
    })

    expect(component.notifications.map(({ title }) => title)).toEqual(['&lt;b&gt;Saved&lt;/b&gt;', 'Sure?'])
    expect(component.notifications[1].accept.label).toBe('Yes')
  })

  it('should forget the notifications of the session after showing them', () => {
    const component = mountNotifications({ timeout: 4000, notification: { options: { title: 'Saved' } } })

    expect(component.$root.getAttribute('x-props')).toBe('{timeout:4000}')
  })

  it('should start empty without notifications in the session', () => {
    expect(mountNotifications({ notification: null, confirmation: null }).notifications).toEqual([])
  })

  it.each([
    ['', '/wireui/icons/outline/check'],
    ['/shop', '/shop/wireui/icons/outline/check']
  ])('should load the icon from the base path "%s"', (basePath, url) => {
    window.fetch = jest.fn().mockReturnValue(new Promise(() => null))
    window.Wireui = { ...WireuiMock, basePath }

    notifications().fillNotificationIcon({ id: 1, icon: { name: 'check', color: '' } })

    expect(window.fetch).toHaveBeenCalledWith(url)
  })
})
