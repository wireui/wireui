import { Entangleable, SupportsLivewire } from '@/alpine/modules/entangleable'

const connect = (model: any, modifiers: object = {}) => {
  const state = { model, writes: [] as any[] }
  let syncFromServer: CallableFunction = jest.fn()

  window.Livewire = {
    find: () => ({
      watch: (_name: string, callback: CallableFunction) => (syncFromServer = callback),
      get: () => state.model,
      $set: (_name: string, value: any) => {
        state.model = value
        state.writes.push(value)
      }
    })
  } as any

  const entangleable = new Entangleable<any>()

  new SupportsLivewire(entangleable, {
    exists: true,
    livewireId: 'id',
    name: 'model',
    modifiers: {
      live: false,
      blur: false,
      debounce: { exists: false, delay: 250 },
      throttle: { exists: false, delay: 250 },
      ...modifiers
    }
  } as any)

  return {
    state,
    entangleable,
    setFromServer: (value: any) => {
      state.model = value
      syncFromServer(value)
    }
  }
}

describe('Testing the livewire support of the entangleable', () => {
  beforeEach(() => jest.useFakeTimers())
  afterEach(() => jest.useRealTimers())

  it.each([
    ['live', { live: true }],
    ['debounce', { debounce: { exists: true, delay: 250 } }],
    ['throttle', { throttle: { exists: true, delay: 250 } }]
  ])('should only write the changes of the component with %s', (_name, modifiers) => {
    const { state, entangleable, setFromServer } = connect('a', modifiers)

    jest.runAllTimers()
    setFromServer('b')
    jest.runAllTimers()

    expect(entangleable.get()).toBe('b')
    expect(state.writes).toEqual([])

    entangleable.set('c')
    jest.runAllTimers()

    expect(state.writes).toEqual(['c'])
  })

  it('should not write a list that did not change', () => {
    const { state, entangleable } = connect([1, 2])

    entangleable.set([1, 2])
    expect(state.writes).toEqual([])

    entangleable.set([1, 3])
    expect(state.writes).toEqual([[1, 3]])
  })

  it('should keep writing after a component rejects a value of the server', () => {
    const { state, entangleable, setFromServer } = connect('a')
    let isStrict = true

    entangleable.watch(() => {
      if (isStrict) throw new Error('Invalid value')
    })

    expect(() => setFromServer('b')).toThrow('Invalid value')

    isStrict = false
    entangleable.set('c')

    expect(state.writes).toEqual(['c'])
  })
})
