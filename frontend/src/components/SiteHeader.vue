<script setup>
import { ref, watch } from 'vue'
import { useShop } from '../stores/shop'
import { useCart } from '../stores/cart'
import { BAG, LOGO } from '../lib/icons'

const shop = useShop()
const cart = useCart()
const bump = ref(false)
const menu = ref(false)
watch(() => cart.count, (n, o) => { if (n > o) { bump.value = false; requestAnimationFrame(() => (bump.value = true)) } })
</script>

<template>
  <header class="top">
    <div class="in">
      <router-link class="logo" to="/"><span v-html="LOGO" style="display:contents"></span>{{ shop.settings.shop_name }}</router-link>
      <nav>
        <router-link to="/shop?line=leather" class="opt" active-class="x-none" exact-active-class="x-none" :class="{ on: $route.path === '/shop' && $route.query.line === 'leather' }">Leather bags</router-link>
        <router-link to="/shop?line=local" class="opt" active-class="x-none" exact-active-class="x-none" :class="{ on: $route.path === '/shop' && $route.query.line === 'local' }">Local bags</router-link>
        <router-link to="/shop" class="opt" active-class="x-none" exact-active-class="x-none" :class="{ on: $route.path === '/shop' && !$route.query.line }">Shop all</router-link>
        <router-link to="/track" class="opt">Track order</router-link>
        <button class="menubtn" @click="menu = !menu" :aria-expanded="menu" aria-label="Menu">☰</button>
        <button class="cartbtn" :class="{ bump }" @click="cart.open = true" :aria-label="`Open cart, ${cart.count} items`" @animationend="bump = false">
          <span v-html="BAG" style="display:contents"></span>Cart <b>{{ cart.count }}</b>
        </button>
      </nav>
    </div>
    <div class="mnav" v-if="menu" @click="menu = false">
      <router-link to="/shop?line=leather">Leather bags</router-link>
      <router-link to="/shop?line=local">Local bags</router-link>
      <router-link to="/shop">Shop all bags</router-link>
      <router-link to="/shop?category=Premium">Premium</router-link>
      <router-link to="/#craft">Our craft</router-link>
      <router-link to="/#faq">Delivery and COD</router-link>
      <router-link to="/track">Track order</router-link>
    </div>
  </header>
</template>
