<script setup>
import { onMounted, ref, watch } from 'vue'
import { api } from '../../lib/api'
import { money, STATUS, fmtDate } from '../../lib/format'

const status = ref('')
const q = ref('')
const page = ref(1)
const d = ref(null)
const err = ref('')
let t
async function load() {
  try { d.value = await api(`/admin/orders?page=${page.value}&status=${status.value}&q=${encodeURIComponent(q.value)}`, { admin: true }); err.value = '' } catch (e) { err.value = e.message }
}
onMounted(load)
watch(status, () => { page.value = 1; load() })
watch(q, () => { clearTimeout(t); t = setTimeout(() => { page.value = 1; load() }, 300) })
watch(page, load)
const tabs = [['', 'All'], ['pending', 'New'], ['confirmed', 'Confirmed'], ['shipped', 'Shipped'], ['delivered', 'Delivered'], ['cancelled', 'Cancelled']]
const count = (s) => (s ? d.value?.counts?.[s] || 0 : Object.values(d.value?.counts || {}).reduce((a, b) => a + Number(b), 0))
</script>

<template>
  <div class="ahead"><h1>Orders</h1></div>
  <div class="tools" style="margin:0">
    <div class="chips"><button v-for="[k, l] in tabs" :key="k" class="chip" :aria-pressed="status === k" @click="status = k">{{ l }} ({{ count(k) }})</button></div>
    <input type="search" v-model="q" placeholder="Search name, phone, order no., city" style="max-width:320px" />
  </div>
  <p class="err" v-if="err">{{ err }}</p>
  <div class="panel" v-if="d">
    <p v-if="!d.data.length" class="muted">No orders here yet.</p>
    <div class="scroll" v-else>
      <table class="tbl stack">
        <thead><tr><th>Order</th><th>Customer</th><th>Phone</th><th>City</th><th>Items</th><th>Total</th><th>Status</th><th>Placed</th></tr></thead>
        <tbody><tr v-for="o in d.data" :key="o.id" class="click" @click="$router.push(`/admin/orders/${o.id}`)">
          <td data-l="Order"><b>{{ o.number }}</b></td><td data-l="Customer">{{ o.customer_name }}</td><td data-l="Phone">{{ o.phone }}</td><td data-l="City">{{ o.city }}</td>
          <td data-l="Items">{{ o.items.reduce((a, i) => a + i.qty, 0) }}</td><td data-l="Total">{{ money(o.total) }}<div class="hint">{{ o.payment_status === 'paid' ? 'Paid' : 'COD unpaid' }}</div></td>
          <td data-l="Status"><span class="badge" :class="STATUS[o.status].tone">{{ STATUS[o.status].label }}</span></td><td data-l="Placed">{{ fmtDate(o.created_at) }}</td>
        </tr></tbody>
      </table>
    </div>
    <div class="row" v-if="d.last_page > 1" style="margin-top:14px;justify-content:center;align-items:center">
      <button class="btn ghost sm" :disabled="page <= 1" @click="page--">Previous</button><span>Page {{ d.page }} of {{ d.last_page }}</span><button class="btn ghost sm" :disabled="page >= d.last_page" @click="page++">Next</button>
    </div>
  </div>
</template>
