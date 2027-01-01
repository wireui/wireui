import { parseConfirmation, parseNotification } from '../notifications/parses'
import { timer } from '../notifications/timer'
import { route } from '../utils/route'
import uuid from '../utils/uuid'

export interface Notifications {
  [index: string]: any
}

export default (): Notifications => ({
  notifications: [],

  init () {
    const { notification, confirmation } = this.$props

    if (notification) this.addNotification(notification)
    if (confirmation) this.addConfirmNotification(confirmation)

    if (notification || confirmation) this.forgetSession()

    this.$nextTick(() => {
      window.Wireui.dispatchHook('notifications:load')
    })
  },
  proccessNotification (notification) {
    notification.id = uuid()

    if (notification.timeout) {
      notification.timer = timer(
        notification.timeout,
        () => {
          notification.onClose()
          notification.onTimeout()
          this.removeNotification(notification.id)
        },
        (percentage) => {
          const progressBar = document.getElementById(`timeout.bar.${notification.id}`)

          if (!progressBar) return

          progressBar.style.width = `${percentage}%`
        }
      )
    }

    this.notifications.push(notification)

    if (notification.icon) {
      this.$nextTick(() => {
        this.fillNotificationIcon(notification)
      })
    }
  },
  forgetSession () {
    this.$root.setAttribute('x-props', `{timeout:${JSON.stringify(this.$props.timeout)}}`)
  },
  withTimeout (options) {
    const { timeout = 8500 } = this.$props

    return { timeout, ...options }
  },
  addNotification (data) {
    const { options, componentId } = Array.isArray(data) ? data[0] : data

    const notification = parseNotification(this.withTimeout(options), componentId)

    this.proccessNotification(notification)
  },
  addConfirmNotification (data) {
    const { options, componentId } = Array.isArray(data) ? data[0] : data

    const notification = parseConfirmation(this.withTimeout(options), componentId)

    this.proccessNotification(notification)
  },
  fillNotificationIcon (notification) {
    const classes = `w-6 h-6 ${notification.icon.color}`.split(' ')

    fetch(route(`icons/outline/${notification.icon.name}`))
      .then(response => response.text())
      .then(text => {
        const svg = new DOMParser().parseFromString(text, 'image/svg+xml').documentElement

        svg.classList.add(...classes)

        document
          ?.getElementById(`notification.${notification.id}`)
          ?.querySelector('.notification-icon')
          ?.replaceChildren(svg)
      })
  },
  removeNotification (id) {
    const index = this.notifications.findIndex(notification => notification.id === id)

    if (~index) { this.notifications.splice(index, 1) }
  },
  closeNotification (notification) {
    notification.onClose()
    notification.onDismiss()
    this.removeNotification(notification.id)
  },
  pauseNotification (notification) {
    notification.timer?.pause()
  },
  resumeNotification (notification) {
    notification.timer?.resume()
  },
  accept (notification) {
    notification.onClose()
    notification.accept.execute()
    this.removeNotification(notification.id)
  },
  reject (notification) {
    notification.onClose()
    notification.reject.execute()
    this.removeNotification(notification.id)
  }
})
