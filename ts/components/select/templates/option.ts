import baseTemplate from './baseTemplate'
import { Option } from '../types'
import { InitTemplate, Template } from '.'
import { escapeHtml } from '@/utils/helpers'

export interface DefaultTemplate extends Template {
  renderSelected: (option: Option) => string
}

export const template: InitTemplate = (): DefaultTemplate => ({
  render (option: Option) {
    return baseTemplate(`
      <div>
        ${escapeHtml(option.label)}

        <span x-show="option.description" class="text-xs opacity-70">
            <br/> ${escapeHtml(option.description)}
          </span>
      </div>
    `)
  },
  renderSelected (option) {
    return `<span>${escapeHtml(option.label)}</span>`
  }
})

export default template
