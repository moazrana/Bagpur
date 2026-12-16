<script setup>
import { computed, onMounted, ref } from 'vue'
import { api } from '../../lib/api'
import { money, STATUS, fmtDate } from '../../lib/format'

const d = ref(null)
const err = ref('')
onMounted(async () => { try { d.value = await api('/admin/dashboard', { admin: true }) } catch (e) { err.value = e.message } })
const peak = computed(() => Math.max(1, ...(d.value?.days || []).map((x) => x.revenue)))
const day = (s) => new Date(s + 'T00:00').toLocaleDateString('en-GB', { day: 'numeric', month: 'short' })
</script>

<template>
  <div class="ahead"><h1>Dashboard</h1><router-link class="btn gold sm" to="/admin/products/new">+ Add a bag</router-link></div>
  <p class="err" v-if="err">{{ err }}</p>
  <template v-if="d">
    <div class="kpis">
      <div class="kpi hl"><span>New orders to confirm</span><b>{{ d.pending }}</b></div>
      <div class="kpi"><span>Ready to ship</span><b>{{ d.to_ship }}</b></div>
      <div class="kpi"><span>Orders today</span><b>{{ d.orders_today }}</b></div>
      <div class="kpi"><span>Sales today</span><b>{{ money(d.revenue_today) }}</b></div>
      <div class="kpi"><span>Sales this month</span><b>{{ money(d.revenue_month) }}</b></div>
      <div class="kpi"><span>COD cash with couriers</span><b>{{ money(d.cod_to_collect) }}</b></div>
    </div>
    <div class="two">
      <div class="panel">
        <h3 style="margin-bottom:6px">Sales, last 14 days</h3>
        <p class="hint">Cancelled orders are not counted.</p>
        <div class="bars"><div v-for="x in d.days" :key="x.date" :title="`${day(x.date)}: ${money(x.revenue)}, ${x.orders} orders`"><i :style="{ height: (x.revenue / peak) * 100 + '%' }"></i>{{ day(x.date).split(' ')[0] }}</div></div>
      </div>
      <div class="panel">
        <h3 style="margin-bottom:10px">Low stock</h3>
        <p v-if="!d.low_stock.length" class="muted">All bags have more than 3 in stock.</p>
        <div v-for="p in d.low_stock" :key="p.id" class="row" style="padding:6px 0;border-bottom:1px solid var(--line)"><router-link :to="`/admin/products/${p.id}`">{{ p.name }}</router-link><span :class="p.stock ? 'badge warn' : 'badge bad'">{{ p.stock ? p.stock + ' left' : 'Sold out' }}</span></div>
        <h3 style="margin:18px 0 10px">Best sellers</h3>
        <p v-if="!d.top.length" class="muted">No sales yet.</p>
        <div v-for="t in d.top" :key="t.name" class="row" style="padding:6px 0;border-bottom:1px solid var(--line)"><span>{{ t.name }}</span><span class="hint">{{ Number(t.qty) }} sold · {{ money(t.revenue) }}</span></div>
      </div>
    </div>
    <div class="panel">
      <div class="ahead" style="margin-bottom:10px"><h3>Latest orders</h3><router-link to="/admin/orders" class="link">All orders</router-link></div>
      <p v-if="!d.recent.length" class="muted">No orders yet. They appear here the moment a customer checks out.</p>
      <div class="scroll" v-else>
        <table class="tbl stack">
          <thead><tr><th>Order</th><th>Customer</th><th>City</th><th>Total</th><th>Status</th><th>Placed</th></tr></thead>
          <tbody><tr v-for="o in d.recent" :key="o.id" class="click" @click="$router.push(`/admin/orders/${o.id}`)">
            <td data-l="Order"><b>{{ o.number }}</b></td><td data-l="Customer">{{ o.customer_name }}</td><td data-l="City">{{ o.city }}</td><td data-l="Total">{{ money(o.total) }}</td>
            <td data-l="Status"><span class="badge" :class="STATUS[o.status].tone">{{ STATUS[o.status].label }}</span></td><td data-l="Placed">{{ fmtDate(o.created_at) }}</td>
          </tr></tbody>
        </table>
      </div>
    </div>
  </template>
</template>
