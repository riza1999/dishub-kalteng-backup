import './bootstrap'
import Swal from 'sweetalert2'
import Alpine from 'alpinejs'

import Swiper from 'swiper'
import 'swiper/css'
import 'swiper/css/navigation'
import 'swiper/css/pagination'
import { Navigation, Pagination, Autoplay } from 'swiper/modules'

// import 'preline/plugin'
import 'preline'

window.Alpine = Alpine
Alpine.start()
window.Swal = Swal

document.addEventListener('DOMContentLoaded', () => {
  const heroSwiper = document.querySelector('.hero-swiper')
  if (heroSwiper) {
    new Swiper('.hero-swiper', {
      modules: [Navigation, Pagination, Autoplay],
      loop: true,
      autoplay: { delay: 4000, disableOnInteraction: false },
      pagination: { el: '.swiper-pagination', clickable: true },
      navigation: { nextEl: '.swiper-button-next', prevEl: '.swiper-button-prev' },
    })
  }
})

import('preline').then(() => {
  const originalGetComputedStyle = window.getComputedStyle
  const mockStyleDeclaration = {
    getPropertyValue: () => '',
    setProperty: () => {},
    removeProperty: () => {},
    item: () => '',
    length: 0
  }

  window.getComputedStyle = function (element, pseudoElt) {
    try {
      if (!element || !element.nodeType || element.nodeType !== 1) {
        return mockStyleDeclaration
      }
      const styles = originalGetComputedStyle.call(this, element, pseudoElt)
      return styles || mockStyleDeclaration
    } catch (e) {
      return mockStyleDeclaration
    }
  }

  const safeInit = () => {
    try {
      if (window.HSStaticMethods) {
        const hasPreline = document.querySelector(
          '[data-hs-collapse], [data-hs-overlay], .hs-dropdown-toggle, .hs-accordion'
        )
        if (hasPreline) {
          window.HSStaticMethods.autoInit()
        }
      }
    } catch (e) {}
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', safeInit)
  } else {
    safeInit()
  }

  document.addEventListener('livewire:navigated', () => setTimeout(safeInit, 100))

  if (window.Livewire) {
    Livewire.hook('morph.updated', () => setTimeout(safeInit, 100))
  }
})
