import { parseConfirmation, parseNotification } from '@/notifications/parses'

declare global {
  interface Window {
    Livewire: any
  }
}

window.Livewire = {
  find: () => null
}

describe('Testing notifications', () => {
  it('should parse notification', () => {
    const options = {
      title: 'Success Notification',
      description: 'Success action'
    }

    const notification = parseNotification(options)

    expect(notification.title).toEqual(options.title)
    expect(notification.description).toEqual(options.description)
    expect(notification.onClose).toBeFunction()
    expect(notification.onTimeout).toBeFunction()
    expect(notification.onDismiss).toBeFunction()
  })

  it('should parse notification with events', () => {
    let onClose = false
    let onTimeout = false
    let onDismiss = false

    const options = {
      title: 'Events Notification',
      onClose () { onClose = true },
      onTimeout () { onTimeout = true },
      onDismiss () { onDismiss = true }
    }

    const notification = parseNotification(options)

    expect(notification.onClose).toBeFunction()
    expect(notification.onTimeout).toBeFunction()
    expect(notification.onDismiss).toBeFunction()

    notification.onClose()
    notification.onTimeout()
    notification.onDismiss()

    expect(onClose).toBeTrue()
    expect(onTimeout).toBeTrue()
    expect(onDismiss).toBeTrue()
  })

  it('should parse confirm notification', () => {
    const options = {
      title: 'Confirm Notification',
      accept: {
        label: 'Save',
        method: 'save'
      },
      reject: {
        label: 'Delete',
        method: 'delete',
        params: 1
      }
    }

    const notification = parseConfirmation(options, 'x-x-x')

    expect(notification.accept.label).toEqual('Save')
    expect(notification.reject.label).toEqual('Delete')
    expect(notification.accept.execute).toBeFunction()
    expect(notification.reject.execute).toBeFunction()
  })

  it('should parse confirm notification with callable actions', () => {
    let accepted = false
    let rejected = false
    const options = {
      title: 'Confirm Notification',
      accept: {
        label: 'Save',
        execute: () => { accepted = true }
      },
      reject: {
        label: 'Delete',
        execute: () => { rejected = true }
      }
    }

    const notification = parseConfirmation(options, 'x-x-x')

    expect(notification.accept.label).toBe('Save')
    expect(notification.reject.label).toBe('Delete')
    expect(notification.accept.execute).toBeFunction()
    expect(notification.reject.execute).toBeFunction()

    notification.reject.execute()
    notification.accept.execute()

    expect(accepted).toBeTrue()
    expect(rejected).toBeTrue()
  })

  it.each([
    ['notification', parseNotification],
    ['confirm notification', parseConfirmation]
  ])('should escape the title and description of a %s', (_, parse) => {
    const notification = parse({
      title: '<img src=x onerror=alert(1)>',
      description: '<b>Tom & Jerry</b>'
    })

    expect(notification.title).toBe('&lt;img src=x onerror=alert(1)&gt;')
    expect(notification.description).toBe('&lt;b&gt;Tom &amp; Jerry&lt;/b&gt;')
  })

  it('should keep the markup when the html option is true', () => {
    const notification = parseNotification({
      title: '<b>Saved</b>',
      description: 'Line one<br>Line two',
      html: true
    })

    expect(notification.title).toBe('<b>Saved</b>')
    expect(notification.description).toBe('Line one<br>Line two')
  })

  it('should escape the markup when the html option is not a boolean', () => {
    const notification = parseNotification({ title: '<b>Saved</b>', html: 'true' as any })

    expect(notification.title).toBe('&lt;b&gt;Saved&lt;/b&gt;')
  })

  it('should keep the missing title and description empty', () => {
    const notification = parseNotification({ icon: 'success' })

    expect(notification.title).toBe('')
    expect(notification.description).toBe('')
  })
})
