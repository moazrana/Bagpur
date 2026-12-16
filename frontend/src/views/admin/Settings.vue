<script setup>
import { onMounted, reactive, ref } from 'vue'
import { api } from '../../lib/api'
import { useShop } from '../../stores/shop'

const shop = useShop()
const f = reactive({})
const perks = ref('')
const msg = ref('')
const err = ref('')
const pw = reactive({ current: '', password: '', password_confirmation: '' })
const pwMsg = ref('')
onMounted(async () => { try { const s = await api('/admin/settings', { admin: true }); Object.assign(f, s); perks.value = (s.perks || []).join('\n') } catch (e) { err.value = e.message } })
async function save() {
  msg.value = ''; err.value = ''
  try {
    const s = await api('/admin/settings', { method: 'PUT', admin: true, body: { ...f, whatsapp: String(f.whatsapp || '').replace(/\D/g, ''), shipping_fee: Number(f.shipping_fee) || 0, free_shipping_over: Number(f.free_shipping_over) || 0, perks: perks.value.split('\n').map((x) => x.trim()).filter(Boolean).slice(0, 4) } })
    Object.assign(f, s); shop.load(); msg.value = 'Saved. Your shop is updated.'
  } catch (e) { err.value = e.message }
}
async function changePw() {
  pwMsg.value = ''
  try { await api('/admin/password', { method: 'POST', admin: true, body: pw }); pwMsg.value = 'Password changed.'; Object.assign(pw, { current: '', password: '', password_confirmation: '' }) } catch (e) { pwMsg.value = e.message }
}
</script>

<template>
  <div class="ahead"><h1>Shop settings</h1></div>
  <form class="panel form" @submit.prevent="save" v-if="f.shop_name !== undefined">
    <h3>Shop</h3>
    <div class="f2"><label>Shop name<input v-model="f.shop_name" maxlength="40" /></label><label>Currency symbol<input v-model="f.currency" maxlength="6" /></label></div>
    <div class="f2">
      <label>WhatsApp number <span class="hint">country code, no leading 0, e.g. 923001234567</span><input v-model="f.whatsapp" inputmode="tel" maxlength="16" /></label>
      <label>Phone <span class="hint">shown in the footer</span><input v-model="f.phone" maxlength="30" /></label>
    </div>
    <div class="f2"><label>Email<input v-model="f.email" type="email" maxlength="120" /></label><label>City or address<input v-model="f.address" maxlength="200" /></label></div>
    <div class="f2"><label>Instagram link<input v-model="f.instagram" placeholder="https://instagram.com/yourshop" /></label><label>Facebook link<input v-model="f.facebook" placeholder="https://facebook.com/yourshop" /></label></div>
    <h3 style="margin-top:10px">Delivery and payment</h3>
    <div class="f3">
      <label>Delivery charge (Rs)<input v-model="f.shipping_fee" type="number" min="0" /></label>
      <label>Free delivery over (Rs) <span class="hint">0 = never free</span><input v-model="f.free_shipping_over" type="number" min="0" /></label>
      <label>Delivery time<input v-model="f.delivery_days" maxlength="60" /></label>
    </div>
    <label class="check"><input type="checkbox" v-model="f.cod_enabled" /> Accept Cash on Delivery orders (turn off to pause ordering)</label>
    <label>Exchange policy<textarea v-model="f.return_policy" maxlength="600"></textarea></label>
    <h3 style="margin-top:10px">Home page</h3>
    <label>Top bar message <span class="hint">empty hides the bar</span><input v-model="f.announcement" maxlength="160" /></label>
    <label>Big headline<input v-model="f.hero_title" maxlength="120" /></label>
    <label>Intro line<textarea v-model="f.hero_lead" maxlength="300"></textarea></label>
    <label>Promises under the headline <span class="hint">one per line, up to 4</span><textarea v-model="perks"></textarea></label>
    <label>Your story<textarea v-model="f.story" maxlength="600"></textarea></label>
    <p class="err" v-if="err">{{ err }}</p><p class="okc" v-if="msg">{{ msg }}</p>
    <button class="btn gold" style="justify-self:start">Save settings</button>
  </form>
  <form class="panel form" @submit.prevent="changePw">
    <h3>Change admin password</h3>
    <div class="f3">
      <label>Current password<input v-model="pw.current" type="password" autocomplete="current-password" /></label>
      <label>New password<input v-model="pw.password" type="password" autocomplete="new-password" minlength="8" /></label>
      <label>Repeat new password<input v-model="pw.password_confirmation" type="password" autocomplete="new-password" /></label>
    </div>
    <p class="hint" v-if="pwMsg">{{ pwMsg }}</p>
    <button class="btn dark sm" style="justify-self:start">Change password</button>
  </form>
</template>
