<script setup>
import { ref } from 'vue'
import { useRouter } from 'vue-router'
import { api, adminToken } from '../../lib/api'
import { LOGO } from '../../lib/icons'

const router = useRouter()
const email = ref('')
const password = ref('')
const msg = ref('')
const busy = ref(false)
async function login() {
  msg.value = ''; busy.value = true
  try {
    const r = await api('/admin/login', { method: 'POST', body: { email: email.value.trim(), password: password.value } })
    adminToken.set(r.token); router.replace('/admin')
  } catch (e) { msg.value = e.message }
  busy.value = false
}
</script>

<template>
  <div class="login">
    <form @submit.prevent="login">
      <div class="logo" style="color:var(--ox)"><span v-html="LOGO" style="display:contents"></span>BagPur admin</div>
      <label>Email<input v-model="email" type="email" autocomplete="username" required /></label>
      <label>Password<input v-model="password" type="password" autocomplete="current-password" required /></label>
      <p class="err" v-if="msg">{{ msg }}</p>
      <button class="btn gold" :disabled="busy">{{ busy ? 'Signing in…' : 'Sign in' }}</button>
      <router-link to="/" class="link">← Back to the shop</router-link>
    </form>
  </div>
</template>
