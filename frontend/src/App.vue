<script setup>
import { computed, onMounted } from 'vue'
import { useRoute } from 'vue-router'
import { useShop } from './stores/shop'
import SiteHeader from './components/SiteHeader.vue'
import SiteFooter from './components/SiteFooter.vue'
import CartDrawer from './components/CartDrawer.vue'

const shop = useShop()
const route = useRoute()
const isAdmin = computed(() => route.path.startsWith('/admin'))
const wa = computed(() => String(shop.settings.whatsapp || '').replace(/\D/g, ''))
onMounted(() => shop.load())
</script>

<template>
  <template v-if="isAdmin"><router-view /></template>
  <template v-else>
    <div class="announce" v-if="shop.settings.announcement">{{ shop.settings.announcement }}</div>
    <SiteHeader />
    <main><router-view /></main>
    <SiteFooter />
    <CartDrawer />
    <a v-if="wa" class="wafloat" :href="`https://wa.me/${wa}`" target="_blank" rel="noopener" aria-label="Chat with us on WhatsApp">
      <svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 2a10 10 0 0 0-8.6 15.1L2 22l5-1.3A10 10 0 1 0 12 2zm5.3 14.1c-.2.6-1.3 1.2-1.8 1.2-.5.1-1 .3-3.4-.7-2.9-1.2-4.7-4.1-4.9-4.3-.1-.2-1.2-1.5-1.2-2.9s.7-2.1 1-2.4c.3-.3.6-.3.8-.3h.6c.2 0 .4 0 .6.5l.9 2.1c.1.2.1.4 0 .6l-.4.6-.4.5c-.1.2-.3.3-.1.6.2.3.8 1.3 1.7 2.1 1.2 1 2.1 1.3 2.4 1.5.3.1.5.1.6-.1l.9-1c.2-.3.4-.2.6-.1l2 .9c.3.1.5.2.5.3.1.2.1.7-.1 1.3z"/></svg>
    </a>
  </template>
  <transition name="fade"><div class="toast" role="status" v-if="shop.toastMsg">{{ shop.toastMsg }}</div></transition>
</template>
