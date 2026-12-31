import Select from '@/components/select'
import { Option, Props } from '@/components/select/types'
import { AlpineMock } from '@tests/helpers'

type Mount = {
  model?: any
  options?: any[]
  multiselect?: boolean
  asyncData?: Partial<Props['asyncData']>
  optionTemplate?: string
}

const noModifiers = {
  live: false,
  blur: false,
  debounce: { exists: false, delay: 250 },
  throttle: { exists: false, delay: 250 }
}

const makeOptions = (values: any[]): Option[] => {
  return values.map(value => ({ value, label: `Option ${value}` }))
}

const mountSelect = ({ model = null, options = [], multiselect = false, asyncData = {}, optionTemplate }: Mount = {}) => {
  const state = { model, writes: [] as any[] }
  const watchers: { [name: string]: CallableFunction } = {}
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

  window.Alpine = { ...AlpineMock, evaluate: jest.fn(() => options), raw: (value: any) => value } as any
  window.IntersectionObserver = jest.fn(() => ({ observe: jest.fn(), unobserve: jest.fn() })) as any

  const select = new Select()
  const optionsContainer = document.createElement('div')

  optionsContainer.scroll = jest.fn()

  select.$root = document.createElement('div')
  select.$watch = (name, callback) => (watchers[name] = callback)
  select.$nextTick = callback => callback()
  select.$refs = {
    popover: document.createElement('div'),
    input: document.createElement('input'),
    json: document.createElement('div'),
    slot: document.createElement('div'),
    optionsContainer,
    listing: document.createElement('ul'),
    container: document.createElement('div')
  }

  if (optionTemplate) {
    const template = document.createElement('template')

    template.innerHTML = optionTemplate
    select.$refs.optionTemplate = template
  }

  select.$props = {
    hasSlot: false,
    searchable: true,
    multiselect,
    clearable: true,
    readonly: false,
    disabled: false,
    placeholder: null,
    optionValue: 'value',
    optionLabel: 'label',
    optionDescription: null,
    template: { name: 'default', config: {} },
    asyncData: { api: null, method: 'GET', optionsPath: null, params: {}, alwaysFetch: false, ...asyncData },
    wireModel: { exists: true, livewireId: 'id', name: 'model', modifiers: noModifiers },
    alpineModel: { exists: false, name: '', modifiers: noModifiers }
  } as any

  select.init()

  return {
    select,
    state,
    watchers,
    setFromServer: (value: any) => {
      state.model = value
      syncFromServer(value)
    }
  }
}

const mockResponse = (body: any) => {
  window.fetch = jest.fn().mockResolvedValue({ ok: true, json: () => Promise.resolve(body) })
  window.Request = jest.fn(() => ({ headers: new Map() })) as any
}

const flushPromises = async () => {
  for (let i = 0; i < 5; i++) await Promise.resolve()
}

describe('Testing the select component', () => {
  describe('values with different types', () => {
    it.each([
      [2, ['1', '2']],
      ['2', [1, 2]],
      [2, [1, 2]]
    ])('should show the option of the model %j from the options %j', (model, values) => {
      const { select, state } = mountSelect({ model, options: makeOptions(values) })

      expect(select.selected?.label).toBe('Option 2')
      expect(select.isSelected(select.options[1])).toBeTrue()
      expect(state.writes).toEqual([])
    })

    it('should show the options of a multiselect model', () => {
      const { select } = mountSelect({ model: [1, 3], options: makeOptions(['1', '2', '3']), multiselect: true })

      expect(select.selectedOptions.map(option => option.label)).toEqual(['Option 1', 'Option 3'])
      expect(select.isSelected(select.options[1])).toBeFalse()
    })

    it('should follow the server without writing the value back in another type', () => {
      const { select, state, watchers, setFromServer } = mountSelect({ model: 1, options: makeOptions(['1', '2']) })
      const previous = select.selected

      setFromServer(2)
      watchers.selected(select.selected, previous)

      expect(select.selected?.label).toBe('Option 2')
      expect(state.writes).toEqual([])
    })

    it('should remove the picked option when it is picked again', () => {
      const { select } = mountSelect({ model: [1, 2], options: makeOptions(['1', '2']), multiselect: true })

      select.select(select.options[0])

      expect(select.selectedOptions.map(option => option.label)).toEqual(['Option 2'])
    })

    it('should show the option zero when the server changes the model to it', () => {
      const { select, setFromServer } = mountSelect({ model: 1, options: makeOptions([0, 1]) })

      setFromServer(0)

      expect(select.selected?.label).toBe('Option 0')
    })

    it('should show nothing when the server empties the model', () => {
      const { select, setFromServer } = mountSelect({ model: 1, options: makeOptions([0, 1]) })

      setFromServer('')

      expect(select.selected).toBeUndefined()
    })

    describe('with an option for the null value', () => {
      const options = [{ value: null, label: 'All' }, { value: 1, label: 'Active' }]

      it('should show it when the model is null', () => {
        const { select } = mountSelect({ options })

        expect(select.selected?.label).toBe('All')
      })

      it('should select it when nothing is selected', () => {
        const { select } = mountSelect({ options })

        select.selected = undefined
        select.select(select.options[0])

        expect(select.selected).toMatchObject({ label: 'All' })
      })
    })

    it('should write the picked value', () => {
      const { select, state, watchers } = mountSelect({ options: makeOptions([1, 2]) })

      select.select(select.options[1])
      watchers.selected(select.selected, undefined)

      expect(state.model).toBe(2)
    })
  })

  describe('searching', () => {
    it('should keep the search results after an option changes', () => {
      const { select, watchers } = mountSelect({
        model: [],
        options: makeOptions([1, 2, 15, 115]),
        multiselect: true
      })

      select.search = '15'
      watchers.search('15')
      select.select(select.displayOptions[0])
      watchers.options(select.options)

      expect(select.displayOptions.map(option => option.value)).toEqual([15, 115])
    })

    it('should show every option without a search', () => {
      const { select, watchers } = mountSelect({ options: makeOptions([1, 2]) })

      watchers.options(select.options)

      expect(select.displayOptions).toHaveLength(2)
    })

    it('should render the options that arrive while the list is open', () => {
      const { select, watchers } = mountSelect({ options: makeOptions([1]) })

      select.$refs.listing.innerHTML = '<li></li>'
      watchers.options(select.options)

      expect(select.$refs.listing.firstElementChild?.getAttribute('rendered')).toBe('false')
    })

    it('should not filter again the options that the server filtered', () => {
      const { select, watchers } = mountSelect({ asyncData: { api: 'http://localhost/users' } })

      select.search = 'pedro@example.com'
      select.options = [{ value: 1, label: 'Pedro' }]
      watchers.options(select.options)

      expect(select.displayOptions.map(option => option.label)).toEqual(['Pedro'])
    })
  })

  describe('selected option from the server', () => {
    const keithy = { value: 2, label: 'Keithy' }

    it.each([
      ['wrapped', { data: [keithy] }, 'data'],
      ['not wrapped', [keithy], 'data'],
      ['without a path', [keithy], null]
    ])('should load it from a response %s', async (_case, response, optionsPath) => {
      mockResponse(response)

      const { select } = mountSelect({ model: 2, asyncData: { api: 'http://localhost/users', optionsPath } })

      await flushPromises()

      expect(select.selected?.label).toBe('Keithy')
    })

    it('should show nothing when the path does not exist', async () => {
      mockResponse({ items: [keithy] })

      const { select } = mountSelect({ model: 2, asyncData: { api: 'http://localhost/users', optionsPath: 'data' } })

      await flushPromises()

      expect(select.selected).toBeUndefined()
    })
  })

  describe('option template', () => {
    const optionTemplate = '<b x-text="option.email"></b>'

    it('should render every option with the template', () => {
      const { select } = mountSelect({ options: makeOptions([1]), optionTemplate })

      expect(select.renderOption(select.options[0])).toContain(optionTemplate)
      expect(select.renderOption(select.options[0])).toContain('select-option')
    })

    it('should not put the values of the option in the markup', () => {
      const { select } = mountSelect({ options: [{ value: 1, label: '<img src=x>' }], optionTemplate })

      expect(select.renderOption(select.options[0])).not.toContain('<img src=x>')
    })

    it('should keep the markup of a slot option', () => {
      const { select } = mountSelect({ options: makeOptions([1]), optionTemplate })

      expect(select.renderOption({ value: 1, label: 'One', html: '<i>One</i>' })).toContain('<i>One</i>')
    })
  })
})
