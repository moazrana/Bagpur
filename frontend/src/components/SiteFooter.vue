<script setup>
import { computed } from 'vue'
import { useShop } from '../stores/shop'

const shop = useShop()
const s = computed(() => shop.settings)
const wa = computed(() => String(s.value.whatsapp || '').replace(/\D/g, ''))
const safe = (u) => (typeof u === 'string' && u.startsWith('https://') ? u : '')
const year = new Date().getFullYear()
</script>

<template>
  <footer class="foot band">
    <div class="wrap cols">
      <div>
        <div class="logo" style="margin-bottom:12px">{{ s.shop_name }}</div>
        <p style="opacity:.8;max-width:30em">Pure leather bags and proudly local bags, made in Pakistan. Questions about a bag, a custom colour or a gift? Message us and a real person will answer.</p>
      </div>
      <div>
        <h3>Shop</h3>
        <div class="list">
          <router-link to="/shop?line=leather">Leather bags</router-link>
          <router-link to="/shop?line=local">Local bags</router-link>
          <router-link v-for="c in (s.categories || []).slice(0, 4)" :key="c" :to="{ path: '/shop', query: { category: c } }">{{ c }}</router-link>
        </div>
      </div>
      <div>
        <h3>Help</h3>
        <div class="list">
          <router-link to="/track">Track your order</router-link>
          <router-link to="/#faq">Delivery and COD</router-link>
          <router-link to="/#faq">Exchanges</router-link>
          <router-link to="/#care">Bag care</router-link>
        </div>
      </div>
      <div>
        <h3>Contact</h3>
        <div class="list">
          <a v-if="wa" :href="`https://wa.me/${wa}`" target="_blank" rel="noopener">WhatsApp +{{ wa }}</a>
          <span v-if="s.phone">Phone: {{ s.phone }}</span>
          <span v-if="s.email">{{ s.email }}</span>
          <a v-if="safe(s.instagram)" :href="safe(s.instagram)" target="_blank" rel="noopener">Instagram</a>
          <a v-if="safe(s.facebook)" :href="safe(s.facebook)" target="_blank" rel="noopener">Facebook</a>
          <span v-if="s.address">{{ s.address }}</span>
          <span v-if="!wa && !s.phone && !s.email" style="opacity:.7">Contact details coming soon.</span>
        </div>
      </div>
    </div>
    <div class="wrap"><p class="small">© {{ year }} {{ s.shop_name }}. Genuine leather bags and local bags by Pakistani artisans. Cash on Delivery across Pakistan.</p></div>
  </footer>
</template>
