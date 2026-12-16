<script setup>
import { computed } from 'vue'
import { bagSVG } from '../lib/bagArt'

const props = defineProps({ src: String, art: String, tone: String, pattern: String, alt: { type: String, default: '' }, eager: Boolean })
const safe = computed(() => (props.src && (props.src.startsWith('/storage/') || props.src.startsWith('https://')) ? props.src : ''))
const svg = computed(() => bagSVG(props.art, props.tone, props.alt || 'Bag', props.pattern))
</script>

<template>
  <img v-if="safe" :src="safe" :alt="alt" :loading="eager ? 'eager' : 'lazy'" />
  <span v-else v-html="svg" style="display:contents"></span>
</template>
