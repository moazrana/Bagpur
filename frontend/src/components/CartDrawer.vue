<script setup>
import { watch } from 'vue'
import { useRouter } from 'vue-router'
import { useCart } from '../stores/cart'
import BagPic from './BagPic.vue'
import { money } from '../lib/format'
import { bagSVG } from '../lib/bagArt'

const cart = useCart()
const router = useRouter()
watch(() => cart.open, (o) => { document.body.style.overflow = o ? 'hidden' : ''; if (o) cart.refresh() })
const go = (p) => { cart.open = false; router.push(p) }
const onKey = (e) => { if (e.key === 'Escape') cart.open = false }
const empty = bagSVG('tote', '#a35a2c', 'Empty cart')
</script>

<template>
  <transition name="fade"><div class="scrim" v-if="cart.open" @click="cart.open = false"></div></transition>
  <transition name="slide">
    <aside class="drawer" v-if="cart.open" role="dialog" aria-label="Your cart" @keydown="onKey" tabindex="-1">
      <div class="dh"><h3>Your cart ({{ cart.count }})</h3><button class="x" @click="cart.open = false" aria-label="Close">×</button></div>
      <div class="db">
        <div v-if="!cart.lines.length" style="text-align:center;display:grid;gap:12px;justify-items:center;padding:30px 0">
          <span v-html="empty" style="width:150px;display:block"></span>
          <h3>Your cart is empty</h3>
          <p class="muted">Every bag here is handmade. Find one you'll carry for years.</p>
        </div>
        <div v-else>
          <div class="freebar" v-if="cart.toFree > 0" style="margin-top:12px">
            <span>Add <b>{{ money(cart.toFree) }}</b> more for free delivery</span>
            <i><b :style="{ width: Math.min(100, 100 * (cart.subtotal - cart.discount) / (cart.subtotal - cart.discount + cart.toFree)) + '%' }"></b></i>
          </div>
          <div class="freebar okc" v-else style="margin-top:12px">You get free delivery on this order</div>
          <div class="line" v-for="l in cart.lines" :key="l.product_id + l.color">
            <div class="th"><BagPic :src="l.image" :art="l.art" :tone="l.tone" :pattern="l.pattern" :alt="l.name" /></div>
            <div>
              <a href="#" @click.prevent="go('/bag/' + l.slug)" style="font-weight:700;text-decoration:none">{{ l.name }}</a>
              <div class="muted" style="font-size:14px">{{ l.color ? l.color + ' · ' : '' }}{{ money(l.price) }}</div>
              <div class="qty s" style="margin-top:6px"><button @click="cart.setQty(l, l.qty - 1)" aria-label="Less">−</button><span>{{ l.qty }}</span><button @click="cart.setQty(l, l.qty + 1)" aria-label="More">+</button></div>
            </div>
            <div style="text-align:right"><b>{{ money(l.price * l.qty) }}</b><br /><button class="link" @click="cart.remove(l)">Remove</button></div>
          </div>
        </div>
      </div>
      <div class="df">
        <template v-if="cart.lines.length">
          <p class="err" v-if="cart.issue">{{ cart.issue }}</p>
          <div class="tot"><span>Subtotal</span><span>{{ money(cart.subtotal) }}</span></div>
          <p class="hint">Pay in cash when your bag arrives. Delivery is worked out at checkout.</p>
          <button class="btn gold" :disabled="!!cart.issue" @click="go('/checkout')">Checkout · Cash on Delivery</button>
          <button class="btn ghost sm" @click="go('/cart')">View full cart</button>
        </template>
        <button v-else class="btn gold" @click="go('/shop')">Browse bags</button>
      </div>
    </aside>
  </transition>
</template>
