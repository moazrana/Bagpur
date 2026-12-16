import { createApp } from 'vue'
import { createPinia } from 'pinia'
import App from './App.vue'
import router from './router'
import './style.css'

// v-reveal: fade sections in as they scroll into view
const io = 'IntersectionObserver' in window ? new IntersectionObserver((es) => es.forEach((e) => { if (e.isIntersecting) { e.target.classList.add('in'); io.unobserve(e.target) } }), { rootMargin: '0px 0px -8% 0px' }) : null
const reveal = { mounted(el) { if (!io) return; el.classList.add('rv'); io.observe(el) }, unmounted(el) { io?.unobserve(el) } }

createApp(App).use(createPinia()).use(router).directive('reveal', reveal).mount('#app')
