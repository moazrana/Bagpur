<script setup>
import { computed, onMounted, ref } from 'vue'
import { useShop } from '../stores/shop'
import { useCart } from '../stores/cart'
import { api } from '../lib/api'
import { money, pct } from '../lib/format'
import { bagInner, bagSVG, patternSwatch, ART_FOR } from '../lib/bagArt'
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

const isLocal = (p) => p.line === 'local'
// "Pure leather. Proudly local. Bags you..." -> the second sentence is shown in gold italics
const heroParts = computed(() => {
  const m = String(s.value.hero_title || '').match(/[^.!?]+[.!?]*\s*/g) || ['']
  return m.length >= 3 ? [m[0], m[1], m.slice(2).join('')] : [m.join(''), '', '']
})
const leather = computed(() => products.value.filter((p) => !isLocal(p)))
const local = computed(() => products.value.filter(isLocal))
const featured = computed(() => {
  const f = leather.value.filter((p) => p.is_featured)
  const l = local.value.filter((p) => p.is_featured)
  // mix both collections so visitors see leather and local bags side by side
  const mix = []
  for (let i = 0; mix.length < 8 && (i < f.length || i < l.length); i++) { if (f[i]) mix.push(f[i]); if (l[i]) mix.push(l[i]) }
  const l2 = mix.length >= 4 ? mix : products.value
  return l2.slice(0, l2.length >= 8 ? 8 : Math.max(4, l2.length - (l2.length % 4)))
})
const localPicks = computed(() => [...local.value].sort((a, b) => b.is_featured - a.is_featured).slice(0, 4))
const premium = computed(() => products.value.find((p) => p.is_premium && p.stock > 0) || products.value.find((p) => p.is_premium))
const cats = computed(() => {
  const m = new Map()
  for (const p of products.value) {
    const c = m.get(p.category) || { name: p.category, n: 0, from: Infinity, p }
    c.n++; c.from = Math.min(c.from, p.price); m.set(p.category, c)
  }
  return [...m.values()]
})
const from = (l) => (l.length ? Math.min(...l.map((p) => p.price)) : 0)
const minPrice = computed(() => from(products.value))
const perks = computed(() => (s.value.perks?.length ? s.value.perks : []).slice(0, 4))
const catArt = (c) => bagSVG(ART_FOR[c.name] || c.p.art, c.p.tone, c.name, c.p.pattern)

const hero = `<svg viewBox="0 0 600 500" aria-label="A leather satchel, a ralli patchwork tote and a truck art crossbody">
 <defs><radialGradient id="hl" cx=".5" cy=".5" r=".5"><stop offset="0" stop-color="#e8b23a" stop-opacity=".32"/><stop offset="1" stop-color="#e8b23a" stop-opacity="0"/></radialGradient></defs>
 <ellipse cx="300" cy="250" rx="290" ry="230" fill="url(#hl)"/>
 <circle cx="300" cy="245" r="190" fill="none" stroke="#e8b23a" stroke-opacity=".25" stroke-dasharray="2 8"/>
 <g transform="translate(300 40) scale(.74)">${bagInner('tote', '#b8322a', 'ralli')}</g>
 <g transform="translate(330 250) scale(.6)">${bagInner('crossbody', '#0f6b5c', 'truck')}</g>
 <g transform="translate(10 120) scale(.92)">${bagInner('satchel', '#a35a2c')}</g></svg>`

const crafts = [
  ['ralli', '#b8322a', 'Ralli', 'Sindhi patchwork, stitched by hand from small pieces of cotton. Every bag is one of a kind.'],
  ['ajrak', '#1f2f5a', 'Ajrak', 'Block-printed cotton in indigo and madder red, the colours of Sindh.'],
  ['truck', '#0f6b5c', 'Truck art', 'Bright, hand-painted flowers and borders in the style of Pakistani trucks.'],
  ['jute', '#b98b4e', 'Jute', 'Natural woven jute: strong, light and plastic-free.'],
  ['kilim', '#7a2e2a', 'Kilim', 'Hand-woven geometric fabric, warm colours and a tough weave.'],
].map(([pat, tone, name, text]) => ({ name, text, svg: patternSwatch(pat, tone, `${name} print`) }))

const words = ['Full-grain leather', 'Sindhi ralli', 'Ajrak block print', 'Truck art', 'Hand-stitched', 'Jute and kilim', 'Cash on Delivery', 'Made in Pakistan']

const faqs = computed(() => [
  ['How does Cash on Delivery work?', `Place your order on the website, no card or advance payment needed. We call or message you to confirm, then the courier brings your bag and you pay in cash at your door.`],
  ['What is the difference between leather and local bags?', 'Leather bags are made from genuine full-grain or vegetable-tanned leather and last for years. Local bags are made by Pakistani artisans from ralli, ajrak, truck art canvas, jute and kilim: colourful, light and easy on the pocket. Every bag page says which collection it is from and lists its materials.'],
  ['How long does delivery take?', `Orders are delivered in ${s.value.delivery_days || '3 to 5 working days'} across Pakistan. Delivery is ${s.value.free_shipping_over > 0 ? `free on orders over ${money(s.value.free_shipping_over)}, otherwise ${money(s.value.shipping_fee)}` : money(s.value.shipping_fee)}.`],
  ['Can I exchange a bag?', s.value.return_policy || 'Exchange within 7 days of delivery if the bag is unused and in its original packaging.'],
  ['Is the leather real?', 'Yes. Every bag in the leather collection is genuine full-grain or vegetable-tanned leather, never bonded or PU leather. Local bags are fabric bags and are always labelled as local, so you know exactly what you are buying.'],
  ['How do I track my order?', 'Use the Track order page with your order number and phone number. You will see whether it is confirmed, on the way or delivered.'],
])
const addPrem = () => { if (premium.value && cart.add(premium.value, premium.value.colors?.[0] || '', 1)) cart.open = true }
</script>

<template>
  <section class="band hero">
    <div class="grain" aria-hidden="true"></div>
    <div class="wrap">
      <div class="hero-copy">
        <p class="kicker"><span></span>Leather bags · Local bags · Cash on Delivery</p>
        <h1>{{ heroParts[0] }}<em v-if="heroParts[1]">{{ heroParts[1] }}</em>{{ heroParts[2] }}</h1>
        <p class="lead">{{ s.hero_lead }}</p>
        <div class="ctas">
          <router-link class="btn gold lg" :to="{ path: '/shop', query: { line: 'leather' } }">Shop leather bags</router-link>
          <router-link class="btn glass lg" :to="{ path: '/shop', query: { line: 'local' } }">Explore local bags</router-link>
        </div>
        <div class="stat" v-if="products.length">
          <div><b>{{ products.length }}</b><span>bags to choose from</span></div>
          <div><b>{{ money(minPrice) }}</b><span>starting price</span></div>
          <div><b>COD</b><span>pay at your door</span></div>
        </div>
      </div>
      <div class="art">
        <div v-html="hero"></div>
        <span class="chip-f a">Pure leather</span>
        <span class="chip-f b">Made in Pakistan</span>
        <span class="chip-f c" v-if="products.length">From {{ money(minPrice) }}</span>
      </div>
    </div>
    <div class="perks">
      <div v-for="(t, i) in perks" :key="t"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round" v-html="PERK_ICONS[i % 4]"></svg>{{ t }}</div>
    </div>
  </section>

  <div class="marquee" aria-hidden="true"><div><span v-for="i in 2" :key="i"><template v-for="w in words" :key="w">{{ w }}<i>✦</i></template></span></div></div>

  <section class="band lines">
    <div class="wrap">
      <div class="head center" v-reveal><div><p class="eyebrow">Two collections, one shop</p><h2>Leather that lasts. <em>Local that shines.</em></h2></div></div>
      <div class="duo">
        <router-link class="line-card lth" :to="{ path: '/shop', query: { line: 'leather' } }" v-reveal>
          <div class="lc-art" v-html="bagSVG('satchel', '#9a4f22', 'Leather satchel')"></div>
          <div class="lc-txt">
            <span class="pill">Pure leather</span>
            <h3>Leather bags</h3>
            <p>Full-grain cowhide, cut and saddle-stitched by hand. Satchels, totes, backpacks and duffels that get better every year.</p>
            <span class="lc-meta" v-if="leather.length">{{ leather.length }} bags · from {{ money(from(leather)) }}</span>
            <span class="btn gold sm">Shop leather <b aria-hidden="true">→</b></span>
          </div>
        </router-link>
        <router-link class="line-card loc" :to="{ path: '/shop', query: { line: 'local' } }" v-reveal>
          <div class="lc-art" v-html="bagSVG('tote', '#b8322a', 'Ralli patchwork tote', 'ralli')"></div>
          <div class="lc-txt">
            <span class="pill">Proudly local</span>
            <h3>Local bags</h3>
            <p>Ralli, ajrak, truck art, jute and kilim, made by artisans across Pakistan. Bright, light and easy on the pocket.</p>
            <span class="lc-meta" v-if="local.length">{{ local.length }} bags · from {{ money(from(local)) }}</span>
            <span class="btn dark sm">Shop local <b aria-hidden="true">→</b></span>
          </div>
        </router-link>
      </div>
    </div>
  </section>

  <section class="band" style="padding-top:0" v-if="cats.length > 1">
    <div class="wrap">
      <div class="head" v-reveal><div><p class="eyebrow">Shop by style</p><h2>Find your kind of bag</h2></div><router-link class="btn ghost sm" to="/shop">View all bags</router-link></div>
      <div class="cats" v-reveal>
        <router-link v-for="c in cats" :key="c.name" class="cat" :to="{ path: '/shop', query: { category: c.name } }">
          <span v-html="catArt(c)" style="display:contents"></span>
          <b>{{ c.name }}</b><span>{{ c.n }} {{ c.n === 1 ? 'bag' : 'bags' }} · from {{ money(c.from) }}</span>
        </router-link>
      </div>
    </div>
  </section>

  <section class="band best">
    <div class="wrap">
      <div class="head" v-reveal><div><p class="eyebrow">Bestsellers</p><h2>The bags people come back for</h2></div><router-link class="btn ghost sm" to="/shop">See all {{ products.length || '' }} bags</router-link></div>
      <div class="grid" v-if="loading"><div class="skel" v-for="i in 4" :key="i"></div></div>
      <p class="err" v-else-if="error">{{ error }}</p>
      <div class="grid" v-else v-reveal><ProductCard v-for="p in featured" :key="p.id" :p="p" /></div>
    </div>
  </section>

  <section class="band spot" v-if="premium">
    <div class="wrap">
      <router-link :to="`/bag/${premium.slug}`" class="pic" style="display:block" v-reveal><BagPic :src="premium.images?.[0]?.url" :art="premium.art" :tone="premium.tone" :pattern="premium.pattern" :alt="premium.name" /></router-link>
      <div style="display:grid;gap:18px;align-content:center" v-reveal>
        <span class="prem in"><span v-html="PREM" style="display:contents"></span>Premium collection</span>
        <h2>{{ premium.name }}</h2>
        <p style="opacity:.85;font-size:18px">{{ premium.description }}</p>
        <div class="price"><b style="font-size:28px;color:var(--brass)">{{ money(premium.price) }}</b><s v-if="pct(premium)" style="color:#bba">{{ money(premium.compare_price) }}</s></div>
        <ul class="feat" v-if="premium.features?.length" style="opacity:.9"><li v-for="f in premium.features" :key="f">{{ f }}</li></ul>
        <div class="ctas"><button class="btn gold" @click="addPrem" :disabled="premium.stock === 0">Add to cart</button><router-link class="btn ghost" :to="`/bag/${premium.slug}`" style="color:var(--on)">See every detail</router-link></div>
      </div>
    </div>
  </section>

  <section class="band localband" id="local" v-if="local.length">
    <div class="wrap">
      <div class="local-top">
        <div v-reveal>
          <p class="eyebrow">Proudly local</p>
          <h2>Made by hands from <em>every corner of Pakistan.</em></h2>
          <p class="muted" style="margin-top:14px;max-width:34em">Our local bags carry the crafts our grandparents grew up with: patchwork from Sindh, block prints, painted trucks and hand-woven rugs. Every purchase supports the artisans who make them.</p>
          <router-link class="btn dark" style="margin-top:22px" :to="{ path: '/shop', query: { line: 'local' } }">Shop all {{ local.length }} local bags</router-link>
        </div>
        <div class="crafts" v-reveal>
          <div v-for="c in crafts" :key="c.name" class="craftt"><span class="sw" v-html="c.svg"></span><div><b>{{ c.name }}</b><p>{{ c.text }}</p></div></div>
        </div>
      </div>
      <div class="grid" style="margin-top:clamp(32px,5vw,56px)" v-reveal><ProductCard v-for="p in localPicks" :key="p.id" :p="p" /></div>
    </div>
  </section>

  <section class="band">
    <div class="wrap">
      <div class="head" v-reveal><div><p class="eyebrow">Simple ordering</p><h2>Order now, pay when it arrives</h2></div></div>
      <div class="how" v-reveal>
        <div><h3>Pick your bag</h3><p class="muted">Leather or local, choose the bag and colour you like and add it to your cart. No account needed.</p></div>
        <div><h3>Place your order</h3><p class="muted">Enter your name, phone and address. Choose Cash on Delivery. It takes under a minute.</p></div>
        <div><h3>Pay at your door</h3><p class="muted">We confirm by phone or WhatsApp, then deliver in {{ s.delivery_days || '3 to 5 working days' }}. Check your bag, then pay the courier in cash.</p></div>
      </div>
    </div>
  </section>

  <section class="band craft" id="craft">
    <div class="wrap">
      <div v-reveal>
        <p class="eyebrow" style="color:var(--brass)">Our craft</p>
        <h2>Made slowly, <em>by hand.</em></h2>
        <p style="margin-top:16px;opacity:.88">{{ s.story }}</p>
      </div>
      <div class="steps" v-reveal>
        <div><b>Choose the hide</b><p>Full-grain leather keeps the strongest top layer of the skin, so it wears in rather than wearing out.</p></div>
        <div><b>Cut by hand</b><p>Each panel is cut to follow the grain, so straps don't stretch and corners hold their shape.</p></div>
        <div><b>Saddle stitched</b><p>Two needles, one waxed thread. If one stitch ever breaks, the seam still holds.</p></div>
        <div><b>Local artisans</b><p>Ralli, ajrak, truck art and kilim come straight from the families who have made them for generations.</p></div>
      </div>
    </div>
  </section>

  <section class="band" id="care">
    <div class="wrap">
      <div class="head" v-reveal><div><p class="eyebrow">Bag care</p><h2>Looking after your bag</h2></div></div>
      <div class="care" v-reveal>
        <div class="box"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M12 3c3 4 6 7 6 11a6 6 0 0 1-12 0c0-4 3-7 6-11z"/></svg><h3>If leather gets wet</h3><p class="muted">Blot it with a dry cloth and let it dry at room temperature, away from heaters and direct sun. Stuff it with paper so it keeps its shape.</p></div>
        <div class="box"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="12" cy="12" r="8"/><path d="M8 12h8M12 8v8"/></svg><h3>Condition twice a year</h3><p class="muted">A thin layer of leather conditioner every six months keeps the hide supple and stops it cracking. Test on a hidden spot first.</p></div>
        <div class="box"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M4 7h16v13H4z"/><path d="M8 7V4h8v3"/></svg><h3>Local bags</h3><p class="muted">Spot clean ralli, ajrak and canvas with cold water and mild soap, and dry in the shade so the colours stay bright. Brush jute dry.</p></div>
      </div>
    </div>
  </section>

  <section class="band" id="faq" style="background:var(--soft)">
    <div class="wrap">
      <div class="head" v-reveal><div><p class="eyebrow">Questions</p><h2>Before you order</h2></div></div>
      <div class="faq"><details v-for="([q, a], i) in faqs" :key="q" :open="i === 0"><summary>{{ q }}</summary><p>{{ a }}</p></details></div>
    </div>
  </section>

  <section class="band cta">
    <div class="wrap" v-reveal>
      <h2>Found the one?</h2>
      <p>Order in under a minute and pay in cash when it reaches your door.</p>
      <div class="ctas" style="justify-content:center">
        <router-link class="btn dark" :to="{ path: '/shop', query: { line: 'leather' } }">Leather bags</router-link>
        <router-link class="btn cream" :to="{ path: '/shop', query: { line: 'local' } }">Local bags</router-link>
      </div>
    </div>
  </section>
</template>
