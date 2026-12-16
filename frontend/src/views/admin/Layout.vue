<script setup>
import { onMounted, ref, watch } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import { api, adminToken } from '../../lib/api'
import { LOGO } from '../../lib/icons'

const router = useRouter()
const pending = ref(0)
const me = ref(null)
const route = useRoute()
const count = async () => { try { pending.value = (await api('/admin/orders?status=pending', { admin: true })).total } catch {} }
onMounted(async () => { try { me.value = await api('/admin/me', { admin: true }) } catch {} count() })
watch(() => route.fullPath, count)
async function logout() {
  try { await api('/admin/logout', { method: 'POST', admin: true }) } catch {}
  adminToken.set(''); router.replace('/admin/login')
}
</script>

<template>
  <div class="admin">
    <aside class="side">
      <router-link to="/admin" class="logo brand" style="font-size:22px;margin-bottom:14px;background:none"><span v-html="LOGO" style="display:contents"></span>BagPur</router-link>
      <router-link to="/admin" active-class="x-none" exact-active-class="router-link-active">Dashboard</router-link>
      <router-link to="/admin/orders">Orders <span class="n" v-if="pending">{{ pending }}</span></router-link>
      <router-link to="/admin/products">Products</router-link>
      <router-link to="/admin/coupons">Discount codes</router-link>
      <router-link to="/admin/settings">Shop settings</router-link>
      <div style="flex:1"></div>
      <a href="/" target="_blank">View shop ↗</a>
      <button @click="logout">Sign out</button>
    </aside>
    <div class="amain"><router-view /></div>
  </div>
</template>
