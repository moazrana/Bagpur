<script setup>
import { ref } from 'vue'
import { useRoute } from 'vue-router'
import { api } from '../lib/api'
import OrderBox from '../components/OrderBox.vue'

const route = useRoute()
const number = ref(String(route.query.number || ''))
const phone = ref('')
try { phone.value = JSON.parse(localStorage.getItem('bagpur-buyer') || '{}').phone || '' } catch {}
const order = ref(null)
const msg = ref('')
const busy = ref(false)
async function find() {
  msg.value = ''; order.value = null
  if (!number.value.trim() || !phone.value.trim()) { msg.value = 'Enter your order number and phone number.'; return }
  busy.value = true
  try { order.value = await api('/orders/track', { method: 'POST', body: { number: number.value.trim(), phone: phone.value.trim() } }) } catch (e) { msg.value = e.message }
  busy.value = false
}
</script>

<template>
  <section class="band pagehead"><div class="wrap"><div class="crumbs"><router-link to="/">Home</router-link> / Track order</div><h1 style="font-size:clamp(34px,5vw,52px)">Track your order</h1></div></section>
  <section class="band" style="padding-top:32px">
    <div class="wrap done" style="max-width:640px">
      <form class="panel form" @submit.prevent="find">
        <label>Order number<input v-model="number" placeholder="BP-261216-AB12" maxlength="20" /></label>
        <label>Phone number used for the order<input v-model="phone" inputmode="tel" maxlength="25" /></label>
        <p class="err" v-if="msg">{{ msg }}</p>
        <button class="btn gold" :disabled="busy">{{ busy ? 'Looking…' : 'Track order' }}</button>
      </form>
      <OrderBox v-if="order" :order="order" />
    </div>
  </section>
</template>
