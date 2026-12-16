<script setup>
import { computed, onMounted, ref } from 'vue'
import { useRoute } from 'vue-router'
import { useShop } from '../stores/shop'
import { money, STATUS } from '../lib/format'
import OrderBox from '../components/OrderBox.vue'

const route = useRoute()
const shop = useShop()
const order = ref(null)
onMounted(() => {
  try {
    const o = JSON.parse(sessionStorage.getItem('bagpur-last-order') || 'null')
    if (o && o.number === route.params.number) order.value = o
  } catch {}
})
const wa = computed(() => String(shop.settings.whatsapp || '').replace(/\D/g, ''))
const waText = computed(() => order.value ? `Hi ${shop.settings.shop_name}! I just placed order ${order.value.number} (${money(order.value.total)}, Cash on Delivery). Please confirm it.` : '')
</script>

<template>
  <section class="band">
    <div class="done">
      <div class="ring">✓</div>
      <h1 style="text-align:center;font-size:clamp(32px,5vw,48px)">Thank you{{ order ? ', ' + order.customer_name.split(' ')[0] : '' }}! Your order is placed.</h1>
      <p style="text-align:center;font-size:18px">Your order number is <b>{{ route.params.number }}</b>. Keep it to track your order.</p>
      <p class="muted" style="text-align:center">We will call or WhatsApp you on {{ order?.phone || 'your number' }} to confirm, then ship it. Delivery takes {{ shop.settings.delivery_days }}. Pay in cash when it arrives.</p>
      <OrderBox v-if="order" :order="order" />
      <div class="ctas" style="justify-content:center">
        <a v-if="wa && order" class="btn wa" :href="`https://wa.me/${wa}?text=${encodeURIComponent(waText)}`" target="_blank" rel="noopener">Confirm faster on WhatsApp</a>
        <router-link class="btn dark" :to="{ path: '/track', query: { number: route.params.number } }">Track this order</router-link>
        <router-link class="btn ghost" to="/shop">Continue shopping</router-link>
      </div>
    </div>
  </section>
</template>
