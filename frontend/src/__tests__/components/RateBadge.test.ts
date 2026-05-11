import { describe, it, expect } from 'vitest'
import { mount } from '@vue/test-utils'
import RateBadge from '@/components/ui/RateBadge.vue'

describe('RateBadge', () => {
  it('shows positive change in red', () => {
    const wrapper = mount(RateBadge, { props: { change: 2.5 } })
    expect(wrapper.text()).toContain('+2.50')
    expect(wrapper.classes()).toContain('text-danger')
  })

  it('shows negative change in green', () => {
    const wrapper = mount(RateBadge, { props: { change: -1.3 } })
    expect(wrapper.text()).toContain('-1.30')
    expect(wrapper.classes()).toContain('text-success')
  })

  it('shows zero as neutral', () => {
    const wrapper = mount(RateBadge, { props: { change: 0 } })
    expect(wrapper.classes()).toContain('text-gray-500')
  })

  it('renders custom suffix', () => {
    const wrapper = mount(RateBadge, { props: { change: 1.0, suffix: ' UAH' } })
    expect(wrapper.text()).toContain('UAH')
  })
})
