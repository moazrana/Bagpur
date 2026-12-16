<script setup>
import { computed, onMounted, ref } from 'vue'
import { useRoute } from 'vue-router'
import { api } from '../../lib/api'
import { money, STATUS, fmtDate } from '../../lib/format'
import { useShop } from '../../stores/shop'

const route = useRoute()
const shop = useShop()
const o = ref(null)
const err = ref('')
const msg = ref('')
const note = ref('')
const busy = ref(false)
onMounted(async () => {
  try { o.value = await api('/admin/orders/' + route.params.id, { admin: true }); note.value = o.value.admin_note || '' } catch (e) { err.value = e.message }
})
async function save(patch, done) {
  busy.value = true; msg.value = ''; err.value = ''
  try { o.value = await api('/admin/orders/' + o.value.id, { method: 'PATCH', admin: true, body: patch }); msg.value = done } catch (e) { err.value = e.message }
  busy.value = false
}
const NEXT = { pending: ['confirmed', 'Confirm order'], confirmed: ['shipped', 'Mark as shipped'], shipped: ['delivered', 'Mark as delivered (cash received)'] }
const phoneIntl = computed(() => { const d = (o.value?.phone || '').replace(/\D/g, ''); return d.startsWith('0') ? '92' + d.slice(1) : d })
const waMsg = computed(() => o.value ? `Assalam o Alaikum ${o.value.customer_name}! This is ${shop.settings.shop_name}. We received your order ${o.value.number}: ${o.value.items.map((i) => `${i.qty} × ${i.name}${i.color ? ` (${i.color})` : ''}`).join(', ')}. Total ${money(o.value.total)}, Cash on Delivery, to ${o.value.address}, ${o.value.city}. Please reply YES to confirm.` : '')
const copy = async () => { try { await navigator.clipboard.writeText(`${o.value.customer_name}\n${o.value.phone}\n${o.value.address}\n${o.value.city}\nCOD: ${money(o.value.total)}\nOrder: ${o.value.number}`); msg.value = 'Address copied for the courier' } catch { msg.value = 'Could not copy' } }
</script>

<template>
  <router-link to="/admin/orders" class="link">← All orders</router-link>
  <p class="err" v-if="err">{{ err }}</p>
  <template v-if="o">
    <div class="ahead"><div><h1>Order {{ o.number }}</h1><p class="muted">Placed {{ fmtDate(o.created_at) }}</p></div><span class="badge" :class="STATUS[o.status].tone" style="font-size:15px;padding:6px 14px">{{ STATUS[o.status].label }}</span></div>
    <p class="okc" v-if="msg">{{ msg }}</p>
    <div class="two">
      <div style="display:grid;gap:22px">
        <div class="panel">
          <h3 style="margin-bottom:12px">Items</h3>
          <table class="tbl"><tbody>
            <tr v-for="(i, k) in o.items" :key="k"><td>{{ i.name }}<div class="hint" v-if="i.color">Colour: {{ i.color }}</div></td><td>{{ i.qty }} × {{ money(i.price) }}</td><td style="text-align:right"><b>{{ money(i.line_total) }}</b></td></tr>
            <tr><td colspan="2">Subtotal</td><td style="text-align:right">{{ money(o.subtotal) }}</td></tr>
            <tr v-if="o.discount"><td colspan="2">Discount ({{ o.coupon_code }})</td><td style="text-align:right">− {{ money(o.discount) }}</td></tr>
            <tr><td colspan="2">Delivery</td><td style="text-align:right">{{ o.shipping_fee ? money(o.shipping_fee) : 'Free' }}</td></tr>
            <tr><td colspan="2"><b>Total (Cash on Delivery)</b></td><td style="text-align:right"><b style="font-size:19px">{{ money(o.total) }}</b></td></tr>
          </tbody></table>
        </div>
        <div class="panel form">
          <h3>Private note</h3>
          <textarea v-model="note" maxlength="500" placeholder="e.g. courier tracking number, call back after 5pm"></textarea>
          <button class="btn dark sm" style="justify-self:start" :disabled="busy" @click="save({ admin_note: note }, 'Note saved')">Save note</button>
        </div>
      </div>
      <div style="display:grid;gap:22px">
        <div class="panel" style="display:grid;gap:10px">
          <h3>Next step</h3>
          <button v-if="NEXT[o.status]" class="btn gold" :disabled="busy" @click="save({ status: NEXT[o.status][0] }, 'Order updated')">{{ NEXT[o.status][1] }}</button>
          <p v-else-if="o.status === 'delivered'" class="okc">Delivered and paid. Nothing left to do.</p>
          <label>Change status
            <select :value="o.status" @change="save({ status: $event.target.value }, 'Status changed')" :disabled="busy"><option v-for="(v, k) in STATUS" :key="k" :value="k">{{ v.label }}</option></select>
          </label>
          <label>Payment
            <select :value="o.payment_status" @change="save({ payment_status: $event.target.value }, 'Payment updated')" :disabled="busy"><option value="unpaid">Not paid yet (COD)</option><option value="paid">Paid</option></select>
          </label>
          <p class="hint">Cancelling puts the bags back in stock.</p>
        </div>
        <div class="panel" style="display:grid;gap:8px">
          <h3>Customer</h3>
          <b>{{ o.customer_name }}</b>
          <span>{{ o.phone }}</span>
          <span v-if="o.email">{{ o.email }}</span>
          <span>{{ o.address }}<br />{{ o.city }}</span>
          <p v-if="o.notes" style="background:var(--soft);padding:10px;border-radius:10px"><b>Customer note:</b> {{ o.notes }}</p>
          <div class="ctas">
            <a class="btn wa sm" :href="`https://wa.me/${phoneIntl}?text=${encodeURIComponent(waMsg)}`" target="_blank" rel="noopener">Confirm on WhatsApp</a>
            <a class="btn ghost sm" :href="`tel:${o.phone}`">Call</a>
            <button class="btn ghost sm" @click="copy">Copy address</button>
          </div>
        </div>
      </div>
    </div>
  </template>
</template>
