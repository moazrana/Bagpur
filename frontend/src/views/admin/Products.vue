<script setup>
import { computed, onMounted, ref } from 'vue'
import { api } from '../../lib/api'
import { money } from '../../lib/format'
import BagPic from '../../components/BagPic.vue'

const list = ref([])
const q = ref('')
const err = ref('')
const armed = ref(null)
const loading = ref(true)
onMounted(async () => { try { list.value = await api('/admin/products', { admin: true }) } catch (e) { err.value = e.message } loading.value = false })
const shown = computed(() => { const t = q.value.toLowerCase(); return list.value.filter((p) => !t || (p.name + ' ' + p.category + ' ' + (p.line || '')).toLowerCase().includes(t)) })
async function del(p) {
  if (armed.value !== p.id) { armed.value = p.id; setTimeout(() => { if (armed.value === p.id) armed.value = null }, 4000); return }
  try { await api('/admin/products/' + p.id, { method: 'DELETE', admin: true }); list.value = list.value.filter((x) => x.id !== p.id) } catch (e) { err.value = e.message }
  armed.value = null
}
async function toggle(p) {
  try {
    const r = await api('/admin/products/' + p.id, { method: 'PUT', admin: true, body: { ...p, is_active: !p.is_active } })
    Object.assign(p, r)
  } catch (e) { err.value = e.message }
}
</script>

<template>
  <div class="ahead"><h1>Products</h1><router-link class="btn gold sm" to="/admin/products/new">+ Add a bag</router-link></div>
  <input type="search" v-model="q" placeholder="Search bags" style="max-width:320px" />
  <p class="err" v-if="err">{{ err }}</p>
  <p v-if="loading" class="muted">Loading…</p>
  <div v-else-if="!list.length" class="empty"><h3>No bags yet</h3><p class="muted">Add your first bag with photos, price and details.</p><router-link class="btn gold" to="/admin/products/new">Add a bag</router-link></div>
  <div style="display:grid;gap:10px">
    <div class="arow" v-for="p in shown" :key="p.id" :style="p.is_active ? '' : 'opacity:.6'">
      <div class="th"><BagPic :src="p.images?.[0]?.url" :art="p.art" :tone="p.tone" :pattern="p.pattern" :alt="p.name" /></div>
      <div>
        <b>{{ p.name }}</b>
        <div class="muted" style="font-size:14px">{{ p.line === 'local' ? 'Local' : 'Leather' }} · {{ p.category }} · {{ money(p.price) }} · <span :style="p.stock <= 3 ? 'color:var(--bad)' : ''">{{ p.stock === 0 ? 'sold out' : p.stock + ' in stock' }}</span>{{ p.is_featured ? ' · bestseller' : '' }}{{ p.is_premium ? ' · premium' : '' }}{{ p.is_active ? '' : ' · hidden from shop' }}</div>
      </div>
      <div class="acts">
        <a class="btn ghost sm" :href="`/bag/${p.slug}`" target="_blank">View</a>
        <button class="btn ghost sm" @click="toggle(p)">{{ p.is_active ? 'Hide' : 'Show' }}</button>
        <router-link class="btn dark sm" :to="`/admin/products/${p.id}`">Edit</router-link>
        <button class="btn danger sm" @click="del(p)">{{ armed === p.id ? 'Tap again to delete' : 'Delete' }}</button>
      </div>
    </div>
  </div>
</template>
