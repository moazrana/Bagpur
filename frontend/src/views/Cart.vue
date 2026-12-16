<script setup>
import { onMounted } from 'vue'
import { useCart } from '../stores/cart'
import { money } from '../lib/format'
import BagPic from '../components/BagPic.vue'

const cart = useCart()
onMounted(() => cart.refresh())
</script>

<template>
  <section class="band pagehead"><div class="wrap"><div class="crumbs"><router-link to="/">Home</router-link> / Cart</div><h1 style="font-size:clamp(34px,5vw,52px)">Your cart</h1></div></section>
  <section class="band" style="padding-top:32px">
    <div class="wrap">
      <div v-if="!cart.lines.length" class="empty"><h3>Your cart is empty</h3><p class="muted">Find a bag you'll carry for years.</p><router-link class="btn gold" to="/shop">Browse bags</router-link></div>
      <div v-else class="co">
        <div class="panel">
          <div class="line" v-for="l in cart.lines" :key="l.product_id + l.color">
            <router-link class="th" :to="`/bag/${l.slug}`"><BagPic :src="l.image" :art="l.art" :tone="l.tone" :pattern="l.pattern" :alt="l.name" /></router-link>
            <div>
              <router-link :to="`/bag/${l.slug}`" style="font-weight:700;text-decoration:none">{{ l.name }}</router-link>
              <div class="muted" style="font-size:14px">{{ l.color ? l.color + ' · ' : '' }}{{ money(l.price) }}</div>
              <div class="qty s" style="margin-top:6px"><button @click="cart.setQty(l, l.qty - 1)" aria-label="Less">−</button><span>{{ l.qty }}</span><button @click="cart.setQty(l, l.qty + 1)" aria-label="More">+</button></div>
            </div>
            <div style="text-align:right"><b>{{ money(l.price * l.qty) }}</b><br /><button class="link" @click="cart.remove(l)">Remove</button></div>
          </div>
          <router-link to="/shop" class="link" style="display:inline-block;margin-top:12px">← Continue shopping</router-link>
        </div>
        <div class="summary">
          <h3>Order summary</h3>
          <div class="row"><span>Subtotal</span><b>{{ money(cart.subtotal) }}</b></div>
          <div class="row"><span>Delivery</span><b>{{ cart.shipping ? money(cart.shipping) : 'Free' }}</b></div>
          <p class="hint" v-if="cart.toFree > 0">Add {{ money(cart.toFree) }} more for free delivery.</p>
          <div class="tot" style="border-top:1px solid var(--line);padding-top:12px"><span>Total</span><span>{{ money(cart.subtotal + cart.shipping) }}</span></div>
          <p class="err" v-if="cart.issue">{{ cart.issue }}</p>
          <router-link class="btn gold" to="/checkout" :style="cart.issue ? 'pointer-events:none;opacity:.5' : ''">Proceed to checkout</router-link>
          <p class="hint">Discount codes can be added at checkout. Pay in cash when your bag arrives.</p>
        </div>
      </div>
    </div>
  </section>
</template>
