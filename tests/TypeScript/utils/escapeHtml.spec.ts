import { escapeHtml } from '@/utils/helpers'

describe('Testing the escapeHtml helper', () => {
  it('should escape html special characters', () => {
    const escaped = escapeHtml('<a href="x" title=\'y\'>&</a>')

    expect(escaped).toBe('&lt;a href=&quot;x&quot; title=&#039;y&#039;&gt;&amp;&lt;/a&gt;')
  })

  it('should return an empty string for null and undefined', () => {
    expect(escapeHtml(null)).toBe('')
    expect(escapeHtml(undefined)).toBe('')
  })

  it('should keep numbers including zero', () => {
    expect(escapeHtml(0)).toBe('0')
    expect(escapeHtml(42)).toBe('42')
  })
})
