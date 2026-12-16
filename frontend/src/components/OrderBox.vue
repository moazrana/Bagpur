<script setup>
import { computed } from 'vue'
import { money, STATUS, fmtDate } from '../lib/format'

const props = defineProps({ order: { type: Object, required: true } })
const steps = ['pending', 'confirmed', 'shipped', 'delivered']
const at = computed(() => steps.indexOf(props.order.status))
</script>

<template>
  <div class="panel" style="display:grid;gap:14px">
    <div class="row" style="flex-wrap:wrap"><div><b>Order {{ order.number }}</b><div class="hint">{{ fmtDate(order.created_at) }} · {{ order.city }}</div></div><span class="badge" :class="STATUS[order.status]?.tone">{{ STATUS[order.status]?.label }}</span></div>
    <div class="timeline" v-if="order.status !== 'cancelled'">
      <div v-for="(s, i) in steps" :key="s" :class="{ on: i <= at }"><i></i>{{ STATUS[s].label }}</div>
    </div>
    <div>
      <div class="row" v-for="(it, i) in order.items" :key="i" style="padding:6px 0;border-bottom:1px solid var(--line)"><span>{{ it.qty }} × {{ it.name }}<span class="hint" v-if="it.color"> ({{ it.color }})</span></span><b>{{ money(it.line_total) }}</b></div>
    </div>
    <div class="row"><span>Subtotal</span><span>{{ money(order.subtotal) }}</span></div>
    <div class="row" v-if="order.discount"><span>Discount<span class="hint" v-if="order.coupon_code"> ({{ order.coupon_code }})</span></span><span class="okc">− {{ money(order.discount) }}</span></div>
    <div class="row"><span>Delivery</span><span>{{ order.shipping_fee ? money(order.shipping_fee) : 'Free' }}</span></div>
    <div class="tot"><span>{{ order.payment_status === 'paid' ? 'Paid' : 'Pay on delivery' }}</span><span>{{ money(order.total) }}</span></div>
    <p class="hint">Payment: Cash on Delivery</p>
  </div>
</template>
