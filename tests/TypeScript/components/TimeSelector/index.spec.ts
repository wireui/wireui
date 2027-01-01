import TimeSelector from '@/components/TimeSelector'
import { AlpineMock } from '@tests/helpers'

const mountSelector = (interval: number, time: string) => {
  const watchers: { [name: string]: CallableFunction } = {}
  const selector = new TimeSelector()
  const list = () => document.createElement('ul')
  const input = document.createElement('input')

  input.value = time

  selector.$root = document.createElement('div')
  selector.$watch = (name, callback) => (watchers[name] = callback)
  selector.$nextTick = callback => callback()
  selector.$refs = { hours: list(), minutes: list(), seconds: list(), period: list(), input }
  selector.$props = {
    interval,
    militaryTime: true,
    withoutSeconds: false,
    disabled: false,
    readonly: false,
    wireModel: { exists: false } as any,
    alpineModel: { exists: false } as any
  }

  selector.init()

  return { selector, watchers }
}

const texts = (list: HTMLUListElement) => Array.from(list.children).map(item => Number(item.innerHTML))

const current = (list: HTMLUListElement) => list.querySelector('.font-semibold')?.innerHTML

describe('Testing the time selector component', () => {
  window.Alpine = AlpineMock

  it('should list every minute with an interval of one', () => {
    const { selector } = mountSelector(1, '10:07:00')

    expect(texts(selector.$refs.minutes)).toEqual([2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12])
    expect(current(selector.$refs.minutes)).toBe('7')
  })

  it('should list only the minutes of the interval', () => {
    const { selector } = mountSelector(15, '10:30:00')

    expect(new Set(texts(selector.$refs.minutes))).toEqual(new Set([0, 15, 30, 45]))
    expect(current(selector.$refs.minutes)).toBe('30')
  })

  it('should select the previous step when the minutes are between two steps', () => {
    const { selector } = mountSelector(15, '10:37:00')

    expect(selector.selection.minutes).toBe(30)
    expect(current(selector.$refs.minutes)).toBe('30')
  })

  it('should keep the bound time in the input when it arrives after the start', () => {
    const { selector } = mountSelector(1, '')

    selector.entangleable.set('16:20:00')

    expect(selector.timeInput).toBe('16:20:00')
    expect(current(selector.$refs.hours)).toBe('16')
  })

  it('should keep the seconds untouched by the interval', () => {
    const { selector } = mountSelector(15, '10:30:07')

    expect(current(selector.$refs.seconds)).toBe('7')
  })
})
