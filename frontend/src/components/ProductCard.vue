<script setup>
import { computed } from 'vue'
import BagPic from './BagPic.vue'
import { money, pct, swatch } from '../lib/format'
import { useCart } from '../stores/cart'
import { PREM } from '../lib/icons'

const props = defineProps({ p: { type: Object, required: true } })
const cart = useCart()
const off = computed(() => pct(props.p))
const quickAdd = () => { if (cart.add(props.p, props.p.colors?.[0] || '', 1)) cart.open = true }
</script>

<template>
  <article class="card" :class="{ isprem: p.is_premium, islocal: p.line === 'local' }">
    <router-link :to="`/bag/${p.slug}`" style="text-decoration:none;display:contents">
      <div class="pic">
        <BagPic :src="p.images?.[0]?.url" :art="p.art" :tone="p.tone" :pattern="p.pattern" :alt="p.name" />
        <span v-if="p.is_premium" class="prem"><span v-html="PREM" style="display:contents"></span>Premium</span>
        <span v-if="off" class="tag sale">Save {{ off }}%</span>
        <span v-else-if="p.is_featured" class="tag">Bestseller</span>
        <span v-if="p.stock === 0" class="tag r">Sold out</span>
        <span v-else-if="p.stock <= 3" class="tag r">Only {{ p.stock }} left</span>
      </div>
      <div class="info">
        <span class="ct"><span class="ln" :class="p.line === 'local' ? 'local' : 'leather'">{{ p.line === 'local' ? 'Local' : 'Leather' }}</span>{{ p.category }}</span>
        <h3>{{ p.name }}</h3>
        <div class="price"><b>{{ money(p.price) }}</b><s v-if="off">{{ money(p.compare_price) }}</s></div>
        <div class="swatches" v-if="p.colors?.length"><i v-for="c in p.colors" :key="c" :style="{ background: swatch(c) }" :title="c"></i></div>
      </div>
    </router-link>
    <button class="btn dark sm quick" :disabled="p.stock === 0" @click="quickAdd">{{ p.stock === 0 ? 'Sold out' : 'Add to cart' }}</button>
  </article>
</template>
