import { mount } from '@vue/test-utils'
import { describe, it, expect } from 'vitest'
import PaginacionNav from '../src/components/PaginacionNav.vue'

describe('PaginacionNav', () => {
  it('muestra correctamente el texto de la página actual', () => {
    const metaInfo = { current_page: 2, last_page: 5, total: 50 }
    const wrapper = mount(PaginacionNav, { props: { meta: metaInfo } })
    
    // Verificamos que imprima "Página 2 de 5" en el HTML
    expect(wrapper.text()).toContain('Página 2 de 5')
  })
})