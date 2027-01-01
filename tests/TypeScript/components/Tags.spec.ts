import Tags from '@/components/Tags'
import { AlpineMock } from '@tests/helpers'

const noModifiers = {
  live: false,
  blur: false,
  debounce: { exists: false, delay: 250 },
  throttle: { exists: false, delay: 250 }
}

const mountTags = ({ model = null as any, max = null as number|null, raw = '', locked = false } = {}) => {
  const state = { model }

  window.Livewire = {
    find: () => ({
      watch: jest.fn(),
      get: () => state.model,
      $set: (_name: string, value: any) => (state.model = value)
    })
  } as any

  const tags = new Tags()
  const input = document.createElement('input')
  const rawInput = document.createElement('input')

  rawInput.value = raw

  tags.$refs = { input, rawInput }
  tags.$props = {
    max,
    locked,
    wireModel: { exists: true, livewireId: 'id', name: 'model', modifiers: noModifiers } as any,
    alpineModel: { exists: false, name: '', modifiers: noModifiers }
  }
  tags.init()

  return {
    tags,
    state,
    input,
    type: (text: string) => {
      input.value = text
      tags.addCompleted()
    },
    press: (method: 'addTyped'|'removeLast') => {
      const event = new KeyboardEvent('keydown', { cancelable: true })

      tags[method](event)

      return event
    },
    paste: (text: string) => {
      const event = { clipboardData: { getData: () => text }, preventDefault: jest.fn() }

      tags.paste(event as any)

      return event
    }
  }
}

describe('Testing the tags component', () => {
  window.Alpine = AlpineMock

  it.each([[null], [[]]])('should add the typed tag when the model starts as %j', model => {
    const { state, input, press } = mountTags({ model })

    input.value = '  first  '

    expect(press('addTyped').defaultPrevented).toBeTrue()
    expect(state.model).toEqual(['first'])
    expect(input.value).toBe('')
  })

  it('should let enter submit the form when nothing is typed', () => {
    const { state, input, press } = mountTags()

    input.value = '   '

    expect(press('addTyped').defaultPrevented).toBeFalse()
    expect(state.model).toBeNull()
  })

  it('should add the pending text when leaving the field', () => {
    const { tags, state, input } = mountTags()

    input.value = 'first'
    tags.addPending()

    expect(state.model).toEqual(['first'])
  })

  it('should add the tag when a comma is typed', () => {
    const { state, input, type } = mountTags()

    type('fir')
    expect(state.model).toBeNull()

    type('first,')
    expect(state.model).toEqual(['first'])
    expect(input.value).toBe('')
  })

  it('should ignore duplicated and empty tags', () => {
    const { state, type } = mountTags({ model: ['first'] })

    type('first,')
    type(' , ,')
    type('second,second,')

    expect(state.model).toEqual(['first', 'second'])
  })

  it('should add every line and item that is pasted', () => {
    const { state, paste } = mountTags()

    expect(paste('one, two\nthree\r\nfour').preventDefault).toHaveBeenCalled()
    expect(state.model).toEqual(['one', 'two', 'three', 'four'])
  })

  it('should paste a single word as normal text', () => {
    const { state, paste } = mountTags()

    expect(paste('one').preventDefault).not.toHaveBeenCalled()
    expect(state.model).toBeNull()
  })

  it('should stop at the max', () => {
    const { tags, state, input, type, paste } = mountTags({ max: 2 })

    paste('one,two,three')
    expect(state.model).toEqual(['one', 'two'])
    expect(tags.isFull).toBeTrue()

    type('four,')
    expect(state.model).toEqual(['one', 'two'])
    expect(input.value).toBe('four,')
  })

  it('should remove a tag', () => {
    const { tags, state } = mountTags({ model: ['one', 'two', 'three'] })

    tags.remove(1)

    expect(state.model).toEqual(['one', 'three'])
  })

  it('should remove the last tag only when the input is empty', () => {
    const { state, input, press } = mountTags({ model: ['one', 'two'] })

    input.value = 'x'
    press('removeLast')
    expect(state.model).toEqual(['one', 'two'])

    input.value = ''
    press('removeLast')
    expect(state.model).toEqual(['one'])
  })

  it('should start with the tags of the form value', () => {
    const { tags } = mountTags({ raw: '["one","two"]' })

    expect(tags.tags).toEqual(['one', 'two'])
    expect(tags.rawValue).toBe('["one","two"]')
  })

  it('should start empty when the form value is not a list', () => {
    expect(mountTags({ raw: 'text' }).tags.tags).toEqual([])
  })

  it('should not change a locked field', () => {
    const { tags, state, press, paste } = mountTags({ model: ['one', 'two'], locked: true })

    press('removeLast')
    paste('three,four')
    tags.remove(0)

    expect(state.model).toEqual(['one', 'two'])
  })

  it('should keep the tags of a list with gaps', () => {
    const { tags, state, type } = mountTags({ model: { 1: 'one', 3: 'two' } })

    expect(tags.tags).toEqual(['one', 'two'])

    type('three,')

    expect(state.model).toEqual(['one', 'two', 'three'])
  })

  it('should show nothing when the model is a text', () => {
    expect(mountTags({ model: 'one' }).tags.tags).toEqual([])
  })

  it('should add a tag to a list that already has repeated tags', () => {
    const { state, type } = mountTags({ model: ['one', 'one'] })

    type('two,')

    expect(state.model).toEqual(['one', 'one', 'two'])
  })
})
