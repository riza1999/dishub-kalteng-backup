import { createInertiaApp } from '@inertiajs/react'
import { createRoot } from 'react-dom/client'

createInertiaApp({
  title: (title) => (title ? `${title} - Dishub Kalteng` : 'Dishub Kalteng'),
  // Lazy: tiap halaman jadi chunk sendiri, jadi dashboard publik tidak mengunduh halaman pengelolaan.
  resolve: (name) => {
    const pages = import.meta.glob('./pages/**/*.jsx')
    return pages[`./pages/${name}.jsx`]()
  },
  setup({ el, App, props }) {
    createRoot(el).render(<App {...props} />)
  },
})
