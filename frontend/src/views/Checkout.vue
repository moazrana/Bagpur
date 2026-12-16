<script setup>
import { onMounted, reactive, ref } from 'vue'
import { useRouter } from 'vue-router'
import { useCart } from '../stores/cart'
import { useShop } from '../stores/shop'
import { api } from '../lib/api'
import { money } from '../lib/format'
import { CASH } from '../lib/icons'
import BagPic from '../components/BagPic.vue'

const cart = useCart()
const shop = useShop()
const router = useRouter()
const f = reactive({ customer_name: '', phone: '', email: '', city: '', address: '', notes: '' })
const errors = ref({})
const msg = ref('')
const busy = ref(false)
const code = ref(cart.coupon?.code || '')
const cMsg = ref('')
const cBusy = ref(false)
const CITIES = ['Karachi', 'Lahore', 'Islamabad', 'Rawalpindi', 'Faisalabad', 'Multan', 'Peshawar', 'Quetta', 'Sialkot', 'Gujranwala', 'Hyderabad', 'Bahawalpur', 'Sargodha', 'Abbottabad']

onMounted(() => {
  cart.refresh()
  try { Object.assign(f, JSON.parse(localStorage.getItem('bagpur-buyer') || '{}'), { notes: '' }) } catch {}
})

async function applyCode() {
  cMsg.value = ''
  if (!code.value.trim()) return
  cBusy.value = true
  try { const r = await cart.applyCoupon(code.value.trim()); cMsg.value = `Code applied: you save ${money(r.discount)}` } catch (e) { cart.coupon = null; cMsg.value = e.message }
  cBusy.value = false
}
const removeCode = () => { cart.coupon = null; code.value = ''; cMsg.value = '' }

async function place() {
  errors.value = {}; msg.value = ''
  const e = {}
  if (!f.customer_name.trim()) e.customer_name = 'Please enter your name.'
  const digits = f.phone.replace(/\D/g, '')
  if (digits.length < 10 || digits.length > 15 || /[^\d\s+()-]/.test(f.phone)) e.phone = 'Please enter a valid mobile number, e.g. 0300 1234567.'
  if (f.email && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(f.email)) e.email = 'That email address does not look right.'
  if (!f.city.trim()) e.city = 'Please enter your city.'
  if (f.address.trim().length < 8) e.address = 'Please enter your full address with house and street.'
  if (Object.keys(e).length) { errors.value = e; msg.value = 'Please check the highlighted fields.'; return }
  if (cart.issue) { msg.value = cart.issue; return }
  busy.value = true
  try {
    const order = await api('/orders', { method: 'POST', body: {
      ...f, payment_method: 'cod', coupon: cart.coupon?.code || null,
      items: cart.lines.map((l) => ({ product_id: l.product_id, qty: l.qty, color: l.color || null })),
    } })
    try {
      localStorage.setItem('bagpur-buyer', JSON.stringify({ customer_name: f.customer_name, phone: f.phone, email: f.email, city: f.city, address: f.address }))
      sessionStorage.setItem('bagpur-last-order', JSON.stringify({ ...order, phone: f.phone }))
    } catch {}
    cart.clear()
    router.replace('/order/' + order.number)
  } catch (err) {
    errors.value = Object.fromEntries(Object.entries(err.errors || {}).map(([k, v]) => [k, v[0]]))
    msg.value = err.message
    if (err.errors?.items) cart.refresh()
    if (err.errors?.coupon) cart.coupon = null
  }
  busy.value = false
}
</script>

<template>
  <section class="band pagehead"><div class="wrap"><div class="crumbs"><router-link to="/">Home</router-link> / <router-link to="/cart">Cart</router-link> / Checkout</div><h1 style="font-size:clamp(34px,5vw,52px)">Checkout</h1></div></section>
  <section class="band" style="padding-top:32px">
    <div class="wrap">
      <div v-if="!cart.lines.length" class="empty"><h3>Your cart is empty</h3><router-link class="btn gold" to="/shop">Browse bags</router-link></div>
      <form v-else class="co" @submit.prevent="place" novalidate>
        <div style="display:grid;gap:20px">
          <div class="panel form">
            <h3>Delivery details</h3>
            <label>Full name<input v-model="f.customer_name" autocomplete="name" maxlength="100" /><span class="err" v-if="errors.customer_name">{{ errors.customer_name }}</span></label>
            <div class="f2">
              <label>Mobile number<input v-model="f.phone" inputmode="tel" autocomplete="tel" maxlength="25" placeholder="0300 1234567" /><span class="err" v-if="errors.phone">{{ errors.phone }}</span></label>
              <label>Email <span class="hint">optional</span><input v-model="f.email" type="email" autocomplete="email" maxlength="150" /><span class="err" v-if="errors.email">{{ errors.email }}</span></label>
            </div>
            <label>City<input v-model="f.city" list="cities" autocomplete="address-level2" maxlength="80" /><datalist id="cities"><option v-for="c in CITIES" :key="c" :value="c" /></datalist><span class="err" v-if="errors.city">{{ errors.city }}</span></label>
            <label>Full address<textarea v-model="f.address" autocomplete="street-address" maxlength="400" placeholder="House number, street, area, nearby landmark"></textarea><span class="err" v-if="errors.address">{{ errors.address }}</span></label>
            <label>Order note <span class="hint">optional, e.g. gift wrap, best time to call</span><input v-model="f.notes" maxlength="400" /></label>
          </div>
          <div class="panel pay">
            <h3>Payment</h3>
            <label class="payopt on" v-if="shop.settings.cod_enabled">
              <input type="radio" checked name="pay" value="cod" />
              <span v-html="CASH" style="display:contents"></span>
              <span>Cash on Delivery<small>Pay the courier in cash when your bag arrives. No advance payment.</small></span>
            </label>
            <p v-else class="err">Ordering is paused right now. Please message us to order.</p>
            <span class="err" v-if="errors.payment_method">{{ errors.payment_method }}</span>
          </div>
        </div>
        <div class="summary">
          <h3>Your order</h3>
          <div class="line" v-for="l in cart.lines" :key="l.product_id + l.color" style="grid-template-columns:60px 1fr auto;padding:8px 0">
            <div class="th" style="width:60px;height:60px;position:relative"><BagPic :src="l.image" :art="l.art" :tone="l.tone" :pattern="l.pattern" :alt="l.name" /></div>
            <div><b style="font-size:15px">{{ l.name }}</b><div class="hint">{{ l.color ? l.color + ' · ' : '' }}Qty {{ l.qty }}</div></div>
            <b style="font-size:15px">{{ money(l.price * l.qty) }}</b>
          </div>
          <div class="coupon" v-if="!cart.coupon">
            <input v-model="code" placeholder="Discount code" aria-label="Discount code" maxlength="40" @keydown.enter.prevent="applyCode" />
            <button type="button" class="btn dark sm" :disabled="cBusy" @click="applyCode">Apply</button>
          </div>
          <div class="row" v-else><span class="okc">Code {{ cart.coupon.code }} applied</span><button type="button" class="link" @click="removeCode">Remove</button></div>
          <p class="hint" :class="{ err: !cart.coupon && cMsg }" v-if="cMsg && !cart.coupon">{{ cMsg }}</p>
          <span class="err" v-if="errors.coupon">{{ errors.coupon }}</span>
          <div class="row"><span>Subtotal</span><b>{{ money(cart.subtotal) }}</b></div>
          <div class="row" v-if="cart.discount"><span>Discount</span><b class="okc">− {{ money(cart.discount) }}</b></div>
          <div class="row"><span>Delivery</span><b>{{ cart.shipping ? money(cart.shipping) : 'Free' }}</b></div>
          <div class="tot" style="border-top:1px solid var(--line);padding-top:12px"><span>Total to pay on delivery</span><span>{{ money(cart.total) }}</span></div>
          <p class="err" v-if="msg">{{ msg }}</p>
          <button class="btn gold" type="submit" :disabled="busy || !shop.settings.cod_enabled">{{ busy ? 'Placing your order…' : `Place order · ${money(cart.total)}` }}</button>
          <p class="hint">By placing the order you agree to pay {{ money(cart.total) }} in cash on delivery. We confirm every order by phone or WhatsApp before it ships.</p>
        </div>
      </form>
    </div>
  </section>
</template>
