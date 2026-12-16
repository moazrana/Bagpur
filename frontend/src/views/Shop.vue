<script setup>
import { computed, onMounted, ref, watch } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import { api } from '../lib/api'
import ProductCard from '../components/ProductCard.vue'

const route = useRoute()
const router = useRouter()
const all = ref([])
const loading = ref(true)
const error = ref('')
const q = ref(String(route.query.q || ''))
const sort = ref(String(route.query.sort || 'feat'))
const inStock = ref(false)
const category = computed(() => String(route.query.category || 'All'))
const line = computed(() => (['leather', 'local'].includes(route.query.line) ? route.query.line : 'all'))
const LINES = [['all', 'All bags'], ['leather', 'Leather bags'], ['local', 'Local bags']]
const inLine = computed(() => all.value.filter((p) => line.value === 'all' || (p.line || 'leather') === line.value))
const title = computed(() => category.value !== 'All' ? category.value : line.value === 'leather' ? 'Leather bags' : line.value === 'local' ? 'Local bags' : 'The collection')
const sub = computed(() => line.value === 'local' ? 'Ralli, ajrak, truck art, jute and kilim, made by artisans across Pakistan. Pay in cash when it arrives.' : line.value === 'leather' ? 'Every bag is handmade from genuine full-grain leather. Pay in cash when it arrives.' : 'Genuine leather bags and colourful local bags, all with Cash on Delivery.')
const setLine = (l) => router.replace({ query: { ...route.query, line: l === 'all' ? undefined : l, category: undefined } })

onMounted(async () => {
  try { all.value = await api('/products?limit=100') } catch (e) { error.value = e.message }
  loading.value = false
})
const cats = computed(() => ['All', ...(inLine.value.some((p) => p.is_premium) ? ['Premium'] : []), ...new Set(inLine.value.map((p) => p.category))])
const list = computed(() => {
  const t = q.value.trim().toLowerCase()
  let l = inLine.value.filter((p) => (category.value === 'All' || (category.value === 'Premium' ? p.is_premium : p.category === category.value))
    && (!t || [p.name, p.category, p.description, p.materials, p.line === 'local' ? 'local' : 'leather', ...(p.colors || [])].join(' ').toLowerCase().includes(t))
    && (!inStock.value || p.stock > 0))
  const by = { feat: (a, b) => b.is_featured - a.is_featured || b.id - a.id, lo: (a, b) => a.price - b.price, hi: (a, b) => b.price - a.price, new: (a, b) => b.id - a.id }
  return l.sort(by[sort.value] || by.feat)
})
const setCat = (c) => router.replace({ query: { ...route.query, category: c === 'All' ? undefined : c } })
watch([q, sort], () => router.replace({ query: { ...route.query, q: q.value || undefined, sort: sort.value === 'feat' ? undefined : sort.value } }))
const reset = () => { q.value = ''; inStock.value = false; router.replace({ query: {} }) }
</script>

<template>
  <section class="band pagehead" :class="{ local: line === 'local' }">
    <div class="wrap">
      <div class="crumbs"><router-link to="/">Home</router-link> / Shop</div>
      <h1 style="font-size:clamp(34px,5vw,52px)">{{ title }}</h1>
      <p class="muted" style="margin-top:8px">{{ sub }}</p>
      <div class="seg" role="group" aria-label="Collection">
        <button v-for="[k, t] in LINES" :key="k" :class="{ lo: k === 'local' }" :aria-pressed="line === k" @click="setLine(k)">{{ t }}</button>
      </div>
    </div>
  </section>
  <section class="band" style="padding-top:32px">
    <div class="wrap">
      <div class="tools">
        <div class="chips" role="group" aria-label="Filter by type">
          <button v-for="c in cats" :key="c" class="chip" :aria-pressed="c === category" @click="setCat(c)">{{ c }}</button>
        </div>
        <input type="search" v-model="q" placeholder="Search bags" aria-label="Search bags" />
        <select v-model="sort" aria-label="Sort">
          <option value="feat">Featured first</option><option value="lo">Price: low to high</option><option value="hi">Price: high to low</option><option value="new">Newest</option>
        </select>
        <label class="check"><input type="checkbox" v-model="inStock" /> In stock only</label>
      </div>
      <div class="grid" v-if="loading"><div class="skel" v-for="i in 6" :key="i"></div></div>
      <p class="err" v-else-if="error">{{ error }}</p>
      <div v-else-if="!list.length" class="empty"><h3>No bags match that</h3><button class="btn dark sm" @click="reset">Show all bags</button></div>
      <template v-else>
        <p class="muted" style="margin-bottom:14px">{{ list.length }} {{ list.length === 1 ? 'bag' : 'bags' }}</p>
        <div class="grid"><ProductCard v-for="p in list" :key="p.id" :p="p" /></div>
      </template>
    </div>
  </section>
</template>
