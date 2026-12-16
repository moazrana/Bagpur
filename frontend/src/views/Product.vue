<script setup>
import { computed, onMounted, onUnmounted, ref, watch } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import { api } from '../lib/api'
import { money, pct, swatch } from '../lib/format'
import { useShop } from '../stores/shop'
import { useCart } from '../stores/cart'
import { CHECK, PREM } from '../lib/icons'
import BagPic from '../components/BagPic.vue'
import ProductCard from '../components/ProductCard.vue'

const route = useRoute()
const router = useRouter()
const shop = useShop()
const cart = useCart()
const p = ref(null)
const related = ref([])
const error = ref('')
const color = ref('')
const qty = ref(1)
const shown = ref(0)
const gal = ref(null)

async function load() {
  p.value = null; error.value = ''; shown.value = 0; qty.value = 1
  try {
    const r = await api('/products/' + encodeURIComponent(route.params.slug))
    p.value = r.product; related.value = r.related; color.value = r.product.colors?.[0] || ''
    document.title = `${r.product.name} | ${shop.settings.shop_name}`
  } catch (e) { error.value = e.status === 404 ? 'This bag is no longer available.' : e.message }
}
onMounted(() => { load(); document.body.classList.add('has-sticky') })
onUnmounted(() => document.body.classList.remove('has-sticky'))
watch(() => route.params.slug, (s) => s && load())

const pics = computed(() => (p.value?.images?.length ? p.value.images : [{ url: '' }]))
const off = computed(() => (p.value ? pct(p.value) : 0))
const max = computed(() => Math.max(1, Math.min(20, p.value?.stock || 0)))
const wa = computed(() => String(shop.settings.whatsapp || '').replace(/\D/g, ''))
const waLink = computed(() => p.value && wa.value ? `https://wa.me/${wa.value}?text=${encodeURIComponent(`Hi ${shop.settings.shop_name}! I'm interested in the ${p.value.name}${color.value ? ` in ${color.value}` : ''} (${money(p.value.price)}). Is it available?`)}` : '')
const perks = computed(() => (shop.settings.perks || []).slice(0, 4))
function go(i) {
  shown.value = (i + pics.value.length) % pics.value.length
  gal.value?.children[shown.value]?.scrollIntoView({ behavior: 'smooth', block: 'nearest', inline: 'start' })
}
const onScroll = (e) => { const el = e.target; shown.value = Math.round(el.scrollLeft / el.clientWidth) }
const add = () => { if (cart.add(p.value, color.value, qty.value)) cart.open = true }
const buyNow = () => { if (cart.add(p.value, color.value, qty.value)) router.push('/checkout') }
</script>

<template>
  <section class="band" style="padding-top:28px">
    <div class="wrap">
      <div v-if="error" class="empty"><h3>{{ error }}</h3><router-link class="btn dark sm" to="/shop">Browse all bags</router-link></div>
      <div v-else-if="!p" class="pd"><div class="skel" style="aspect-ratio:1"></div><div class="skel" style="aspect-ratio:auto;height:400px"></div></div>
      <template v-else>
        <div class="crumbs"><router-link to="/">Home</router-link> / <router-link to="/shop">Shop</router-link> / <router-link :to="{ path: '/shop', query: { line: p.line === 'local' ? 'local' : 'leather' } }">{{ p.line === 'local' ? 'Local bags' : 'Leather bags' }}</router-link> / <router-link :to="{ path: '/shop', query: { line: p.line === 'local' ? 'local' : 'leather', category: p.category } }">{{ p.category }}</router-link> / {{ p.name }}</div>
        <div class="pd">
          <div>
            <div class="galwrap">
              <div class="gal" ref="gal" @scroll.passive="onScroll" tabindex="0" @keydown.right="go(shown + 1)" @keydown.left="go(shown - 1)" aria-label="Photos">
                <div v-for="(im, i) in pics" :key="i"><BagPic :src="im.url" :art="p.art" :tone="p.tone" :pattern="p.pattern" :alt="`${p.name}, photo ${i + 1}`" :eager="i === 0" /></div>
              </div>
              <template v-if="pics.length > 1">
                <button class="galnav l" @click="go(shown - 1)" aria-label="Previous photo">‹</button>
                <button class="galnav r" @click="go(shown + 1)" aria-label="Next photo">›</button>
              </template>
            </div>
            <div class="thumbs" v-if="pics.length > 1">
              <button v-for="(im, i) in pics" :key="i" :class="{ on: i === shown }" @click="go(i)" :aria-label="`Photo ${i + 1}`"><BagPic :src="im.url" :art="p.art" :tone="p.tone" :pattern="p.pattern" alt="" /></button>
            </div>
          </div>
          <div class="pdinfo">
            <span v-if="p.is_premium" class="prem in"><span v-html="PREM" style="display:contents"></span>Premium</span>
            <span class="muted ct" style="font-weight:700;display:flex;gap:8px;align-items:center"><span class="ln" :class="p.line === 'local' ? 'local' : 'leather'">{{ p.line === 'local' ? 'Local bag' : 'Pure leather' }}</span>{{ p.category }}</span>
            <h1 style="font-size:clamp(32px,4vw,46px)">{{ p.name }}</h1>
            <div class="price"><b>{{ money(p.price) }}</b><template v-if="off"><s>{{ money(p.compare_price) }}</s><span class="badge warn">Save {{ money(p.compare_price - p.price) }}</span></template></div>
            <span class="stock" :class="p.stock <= 3 ? 'low' : 'in'">{{ p.stock === 0 ? 'Sold out. Message us to reserve the next one.' : p.stock <= 3 ? `Only ${p.stock} left in stock` : 'In stock, ready to ship' }}</span>
            <p v-if="p.description">{{ p.description }}</p>
            <div v-if="p.colors?.length">
              <p style="font-weight:700;margin-bottom:8px">Colour: {{ color }}</p>
              <div class="opts"><button v-for="c in p.colors" :key="c" :aria-pressed="c === color" @click="color = c"><i :style="{ background: swatch(c) }"></i>{{ c }}</button></div>
            </div>
            <div class="buy">
              <div class="qty"><button @click="qty = Math.max(1, qty - 1)" aria-label="Less">−</button><span>{{ qty }}</span><button @click="qty = Math.min(max, qty + 1)" aria-label="More">+</button></div>
              <button class="btn dark" :disabled="p.stock === 0" @click="add">Add to cart</button>
            </div>
            <button class="btn gold" :disabled="p.stock === 0" @click="buyNow">Buy now · Cash on Delivery</button>
            <a v-if="waLink" class="btn wa sm" :href="waLink" target="_blank" rel="noopener">Ask about this bag on WhatsApp</a>
            <div class="assure"><div v-for="t in perks" :key="t"><span v-html="CHECK" style="display:contents"></span>{{ t }}</div></div>
            <div v-if="p.features?.length"><p style="font-weight:700;margin-bottom:6px">Highlights</p><ul class="feat"><li v-for="f in p.features" :key="f">{{ f }}</li></ul></div>
            <dl class="specs">
              <template v-if="p.materials"><dt>Materials</dt><dd>{{ p.materials }}</dd></template>
              <template v-if="p.dimensions"><dt>Size</dt><dd>{{ p.dimensions }}</dd></template>
              <template v-if="p.colors?.length"><dt>Colours</dt><dd>{{ p.colors.join(', ') }}</dd></template>
              <dt>Delivery</dt><dd>{{ shop.settings.delivery_days }}, Cash on Delivery</dd>
              <dt>Exchange</dt><dd>{{ shop.settings.return_policy }}</dd>
            </dl>
          </div>
        </div>
        <div v-if="related.length" style="margin-top:clamp(48px,7vw,88px)">
          <div class="head"><h2>You may also like</h2></div>
          <div class="grid"><ProductCard v-for="r in related" :key="r.id" :p="r" /></div>
        </div>
        <div class="stickybuy"><div><b>{{ money(p.price) }}</b><div class="hint">{{ color }}</div></div><button class="btn gold" :disabled="p.stock === 0" @click="add">Add to cart</button></div>
      </template>
    </div>
  </section>
</template>
