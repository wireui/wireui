import Currency from '@/components/inputs/currency'
import Maskable from '@/components/inputs/maskable'
import { AlpineMock } from '@tests/helpers'

const mountInput = (input: Maskable|Currency, props: object, value = '') => {
  const watchers: { [name: string]: CallableFunction } = {}
  const rawInput = document.createElement('input')

  rawInput.value = value

  input.$watch = (name, callback) => (watchers[name] = callback)
  input.$refs = { input: document.createElement('input'), rawInput }
  input.$props = {
    emitFormatted: true,
    wireModel: { exists: false },
    alpineModel: { exists: false },
    ...props
  } as any

  input.init()

  return {
    type: (typed: string) => {
      input.input = typed
      watchers.input(typed)
    }
  }
}

const cases: [string, () => Maskable|Currency, object, string, string][] = [
  ['maskable', () => new Maskable(), { mask: 'AAA-####' }, 'abc1', 'ABC-1'],
  ['maskable with many masks', () => new Maskable(), { mask: ['(##) ####-####', '(##) #####-####'] }, '11', '(11'],
  ['currency', () => new Currency(), { thousands: ',', decimal: '.', precision: 2 }, '1234', '1,234']
]

describe('Testing the inputs that emit the formatted value', () => {
  window.Alpine = AlpineMock

  it.each(cases)('should stay empty when leaving an empty %s', (_name, make, props) => {
    const input = make()

    mountInput(input, props)
    input.onBlur()

    expect(input.input).toBeNull()
    expect(input.entangleable.get()).toBeNull()
  })

  it.each(cases)('should become empty when the %s is erased', (_name, make, props, typed, formatted) => {
    const input = make()
    const { type } = mountInput(input, props)

    type(typed)
    expect(input.entangleable.get()).toBe(formatted)

    type('')
    expect(input.input).toBeNull()
  })

  it.each(cases)('should show the number zero in the %s', (_name, make, props) => {
    const input = make()

    mountInput(input, props)
    input.entangleable.set(0 as any)

    expect(input.input).toBe('0')
  })
})

describe('Testing negative values in the currency input', () => {
  const config = { emitFormatted: false, thousands: ',', decimal: '.', precision: 2 }

  it('should keep the minus sign while the number is not typed yet', () => {
    const input = new Currency()
    const { type } = mountInput(input, config)

    type('-')

    expect(input.input).toBe('-')
    expect(input.entangleable.get()).toBeNull()
  })

  it('should keep the minus sign when it replaces a number', () => {
    const input = new Currency()
    const { type } = mountInput(input, config)

    type('5')
    type('-')

    expect(input.input).toBe('-')
    expect(input.entangleable.get()).toBeNull()
  })

  it('should follow the value that comes from outside', () => {
    const input = new Currency()

    mountInput(input, config)
    input.entangleable.set(1234.5)

    expect(input.input).toBe('1,234.5')
  })

  it('should clear a lone minus sign when leaving the field', () => {
    const input = new Currency()
    const { type } = mountInput(input, config)

    type('-')
    input.onBlur()

    expect(input.input).toBeNull()
  })

  it('should save the negative number', () => {
    const input = new Currency()
    const { type } = mountInput(input, config)

    type('-1234.5')

    expect(input.input).toBe('-1,234.5')
    expect(input.entangleable.get()).toBe(-1234.5)
  })
})
