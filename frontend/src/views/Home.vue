<script setup>
import { computed, onMounted, ref } from 'vue'
import { useShop } from '../stores/shop'
import { useCart } from '../stores/cart'
import { api } from '../lib/api'
import { money, pct } from '../lib/format'
import { bagInner, bagSVG, ART_FOR } from '../lib/bagArt'
import { PERK_ICONS, PREM } from '../lib/icons'
import ProductCard from '../components/ProductCard.vue'
import BagPic from '../components/BagPic.vue'

const shop = useShop()
const cart = useCart()
const s = computed(() => shop.settings)
const products = ref([])
const loading = ref(true)
const error = ref('')

onMounted(async () => {
  try { products.value = await api('/products?limit=100') } catch (e) { error.value = e.message }
  loading.value = false
})

const featured = computed(() => {
  const f = products.value.filter((p) => p.is_featured)
  return (f.length >= 3 ? f : products.value).slice(0, 8)
})
const premium = computed(() => products.value.find((p) => p.is_premium && p.stock > 0) || products.value.find((p) => p.is_premium))
const cats = computed(() => {
  const m = new Map()
  for (const p of products.value) {
    const c = m.get(p.category) || { name: p.category, n: 0, from: Infinity, p }
    c.n++; c.from = Math.min(c.from, p.price); m.set(p.category, c)
  }
  return [...m.values()]
})
const minPrice = computed(() => (products.value.length ? Math.min(...products.value.map((p) => p.price)) : 0))
const perks = computed(() => (s.value.perks?.length ? s.value.perks : []).slice(0, 4))
const catArt = (c) => bagSVG(ART_FOR[c.name] || c.p.art, c.p.tone, c.name)
const hero = `<svg viewBox="0 0 560 470" aria-label="Two handmade leather bags">
 <defs><radialGradient id="hl" cx=".5" cy=".5" r=".5"><stop offset="0" stop-color="#e8b23a" stop-opacity=".28"/><stop offset="1" stop-color="#e8b23a" stop-opacity="0"/></radialGradient></defs>
 <ellipse cx="290" cy="230" rx="270" ry="220" fill="url(#hl)"/>
 <g transform="translate(250 150) scale(.72)" opacity=".92">${bagInner('crossbody', '#3a1d14')}</g>
 <g transform="translate(40 92) scale(1.02)">${bagInner('satchel', '#a35a2c')}</g></svg>`
const faqs = computed(() => [
  ['How does Cash on Delivery work?', `Place your order on the website, no card or advance payment needed. We call or message you to confirm, then the courier brings your bag and you pay in cash at your door.`],
  ['How long does delivery take?', `Orders are delivered in ${s.value.delivery_days || '3 to 5 working days'} across Pakistan. Delivery is ${s.value.free_shipping_over > 0 ? `free on orders over ${money(s.value.free_shipping_over)}, otherwise ${money(s.value.shipping_fee)}` : money(s.value.shipping_fee)}.`],
  ['Can I exchange a bag?', s.value.return_policy || 'Exchange within 7 days of delivery if the bag is unused and in its original packaging.'],
  ['Is it real leather?', 'Yes. Every bag is genuine full-grain or vegetable-tanned leather, never bonded or PU leather. The materials are listed on each bag\'s page.'],
  ['How do I track my order?', 'Use the Track order page with your order number and phone number. You will see whether it is confirmed, on the way or delivered.'],
])
const addPrem = () => { if (premium.value && cart.add(premium.value, premium.value.colors?.[0] || '', 1)) cart.open = true }
</script>

<template>
  <section class="band hero">
    <div class="wrap">
      <div>
        <p class="eyebrow" style="color:var(--brass)">Handmade leather bags · Cash on Delivery</p>
        <h1>{{ s.hero_title }}</h1>
        <p class="lead">{{ s.hero_lead }}</p>
        <div class="ctas">
          <router-link class="btn gold" to="/shop">Shop the collection</router-link>
          <router-link class="btn ghost" to="/#craft" style="color:var(--on)">See how they're made</router-link>
        </div>
        <div class="stat" v-if="products.length">
          <div><b>{{ products.length }}</b><span>bags in the collection</span></div>
          <div><b>{{ money(minPrice) }}</b><span>starting price</span></div>
          <div><b>{{ cats.length }}</b><span>styles</span></div>
        </div>
      </div>
      <div class="art" v-html="hero"></div>
    </div>
    <div class="perks">
      <div v-for="(t, i) in perks" :key="t"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round" v-html="PERK_ICONS[i % 4]"></svg>{{ t }}</div>
    </div>
  </section>

  <section class="band" v-if="cats.length > 1">
    <div class="wrap">
      <div class="head"><div><p class="eyebrow">Shop by style</p><h2>Find your kind of bag</h2></div><router-link class="btn ghost sm" to="/shop">View all bags</router-link></div>
      <div class="cats">
        <router-link v-for="c in cats" :key="c.name" class="cat" :to="{ path: '/shop', query: { category: c.name } }">
          <span v-html="catArt(c)" style="display:contents"></span>
          <b>{{ c.name }}</b><span>{{ c.n }} {{ c.n === 1 ? 'bag' : 'bags' }} · from {{ money(c.from) }}</span>
        </router-link>
      </div>
    </div>
  </section>

  <section class="band" style="padding-top:0">
    <div class="wrap">
      <div class="head"><div><p class="eyebrow">Bestsellers</p><h2>The bags people come back for</h2></div></div>
      <div class="grid" v-if="loading"><div class="skel" v-for="i in 4" :key="i"></div></div>
      <p class="err" v-else-if="error">{{ error }}</p>
      <div class="grid" v-else><ProductCard v-for="p in featured" :key="p.id" :p="p" /></div>
      <div style="text-align:center;margin-top:32px" v-if="products.length > featured.length"><router-link class="btn dark" to="/shop">See all {{ products.length }} bags</router-link></div>
    </div>
  </section>

  <section class="band spot" v-if="premium">
    <div class="wrap">
      <router-link :to="`/bag/${premium.slug}`" class="pic" style="display:block"><BagPic :src="premium.images?.[0]?.url" :art="premium.art" :tone="premium.tone" :alt="premium.name" /></router-link>
      <div style="display:grid;gap:18px;align-content:center">
        <span class="prem in"><span v-html="PREM" style="display:contents"></span>Premium collection</span>
        <h2>{{ premium.name }}</h2>
        <p style="opacity:.85;font-size:18px">{{ premium.description }}</p>
        <div class="price"><b style="font-size:28px;color:var(--brass)">{{ money(premium.price) }}</b><s v-if="pct(premium)" style="color:#bba">{{ money(premium.compare_price) }}</s></div>
        <ul class="feat" v-if="premium.features?.length" style="opacity:.9"><li v-for="f in premium.features" :key="f">{{ f }}</li></ul>
        <div class="ctas"><button class="btn gold" @click="addPrem" :disabled="premium.stock === 0">Add to cart</button><router-link class="btn ghost" :to="`/bag/${premium.slug}`" style="color:var(--on)">See every detail</router-link></div>
      </div>
    </div>
  </section>

  <section class="band">
    <div class="wrap">
      <div class="head"><div><p class="eyebrow">Simple ordering</p><h2>Order now, pay when it arrives</h2></div></div>
      <div class="how">
        <div><h3>Pick your bag</h3><p class="muted">Choose the bag and colour you like and add it to your cart. No account needed.</p></div>
        <div><h3>Place your order</h3><p class="muted">Enter your name, phone and address. Choose Cash on Delivery. It takes under a minute.</p></div>
        <div><h3>Pay at your door</h3><p class="muted">We confirm by phone or WhatsApp, then deliver in {{ s.delivery_days || '3 to 5 working days' }}. Check your bag, then pay the courier in cash.</p></div>
      </div>
    </div>
  </section>

  <section class="band craft" id="craft">
    <div class="wrap">
      <div>
        <p class="eyebrow" style="color:var(--brass)">Our craft</p>
        <h2>Made slowly, by hand.</h2>
        <p style="margin-top:16px;opacity:.88">{{ s.story }}</p>
      </div>
      <div class="steps">
        <div><b>Choose the hide</b><p>Full-grain leather keeps the strongest top layer of the skin, so it wears in rather than wearing out.</p></div>
        <div><b>Cut by hand</b><p>Each panel is cut to follow the grain, so straps don't stretch and corners hold their shape.</p></div>
        <div><b>Saddle stitched</b><p>Two needles, one waxed thread. If one stitch ever breaks, the seam still holds.</p></div>
        <div><b>Edges burnished</b><p>Edges are sanded, dyed and polished until smooth, so they don't fray at the corners.</p></div>
      </div>
    </div>
  </section>

  <section class="band" id="care">
    <div class="wrap">
      <div class="head"><div><p class="eyebrow">Leather care</p><h2>Looking after your bag</h2></div></div>
      <div class="care">
        <div class="box"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M12 3c3 4 6 7 6 11a6 6 0 0 1-12 0c0-4 3-7 6-11z"/></svg><h3>If it gets wet</h3><p class="muted">Blot it with a dry cloth and let it dry at room temperature, away from heaters and direct sun. Stuff it with paper so it keeps its shape.</p></div>
        <div class="box"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="12" cy="12" r="8"/><path d="M8 12h8M12 8v8"/></svg><h3>Condition twice a year</h3><p class="muted">A thin layer of leather conditioner every six months keeps the hide supple and stops it cracking. Test on a hidden spot first.</p></div>
        <div class="box"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M4 7h16v13H4z"/><path d="M8 7V4h8v3"/></svg><h3>Store it breathing</h3><p class="muted">Keep it in the cotton dust bag, never in plastic. Leather needs air, and plastic traps moisture that leads to mould.</p></div>
      </div>
    </div>
  </section>

  <section class="band" id="faq" style="background:var(--soft)">
    <div class="wrap">
      <div class="head"><div><p class="eyebrow">Questions</p><h2>Before you order</h2></div></div>
      <div class="faq"><details v-for="([q, a], i) in faqs" :key="q" :open="i === 0"><summary>{{ q }}</summary><p>{{ a }}</p></details></div>
    </div>
  </section>

  <section class="band cta">
    <div class="wrap">
      <h2>Found the one?</h2>
      <p>Order in under a minute and pay in cash when it reaches your door.</p>
      <router-link class="btn dark" to="/shop">Shop the collection</router-link>
    </div>
  </section>
</template>
