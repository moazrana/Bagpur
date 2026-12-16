<script setup>
import { onMounted, reactive, ref } from 'vue'
import { api } from '../../lib/api'
import { money } from '../../lib/format'

const list = ref([])
const err = ref('')
const editing = ref(null)
const blank = () => ({ code: '', type: 'percent', value: 10, min_subtotal: 0, max_uses: '', expires_at: '', is_active: true })
const f = reactive(blank())
const load = async () => { try { list.value = await api('/admin/coupons', { admin: true }) } catch (e) { err.value = e.message } }
onMounted(load)
const edit = (c) => { editing.value = c?.id || 'new'; Object.assign(f, blank(), c ? { ...c, max_uses: c.max_uses ?? '', expires_at: c.expires_at || '' } : {}) }
async function save() {
  err.value = ''
  const body = { ...f, value: Number(f.value), min_subtotal: Number(f.min_subtotal) || 0, max_uses: f.max_uses === '' ? null : Number(f.max_uses), expires_at: f.expires_at || null }
  try {
    await api(editing.value === 'new' ? '/admin/coupons' : '/admin/coupons/' + editing.value, { method: editing.value === 'new' ? 'POST' : 'PUT', admin: true, body })
    editing.value = null; load()
  } catch (e) { err.value = e.message }
}
async function del(c) { try { await api('/admin/coupons/' + c.id, { method: 'DELETE', admin: true }); load() } catch (e) { err.value = e.message } }
const desc = (c) => (c.type === 'percent' ? `${c.value}% off` : `${money(c.value)} off`) + (c.min_subtotal ? ` orders over ${money(c.min_subtotal)}` : '')
</script>

<template>
  <div class="ahead"><h1>Discount codes</h1><button class="btn gold sm" @click="edit(null)">+ New code</button></div>
  <p class="err" v-if="err">{{ err }}</p>
  <form v-if="editing" class="panel form" @submit.prevent="save">
    <h3>{{ editing === 'new' ? 'New discount code' : 'Edit ' + f.code }}</h3>
    <div class="f3">
      <label>Code<input v-model="f.code" maxlength="40" placeholder="EID20" style="text-transform:uppercase" /></label>
      <label>Type<select v-model="f.type"><option value="percent">Percent off</option><option value="fixed">Rupees off</option></select></label>
      <label>{{ f.type === 'percent' ? 'Percent' : 'Amount (Rs)' }}<input v-model="f.value" type="number" min="1" /></label>
    </div>
    <div class="f3">
      <label>Minimum order (Rs)<input v-model="f.min_subtotal" type="number" min="0" /></label>
      <label>Max uses <span class="hint">empty = unlimited</span><input v-model="f.max_uses" type="number" min="1" /></label>
      <label>Expires on <span class="hint">optional</span><input v-model="f.expires_at" type="date" /></label>
    </div>
    <label class="check"><input type="checkbox" v-model="f.is_active" /> Active</label>
    <div class="ctas"><button class="btn gold">Save code</button><button type="button" class="btn ghost" @click="editing = null">Cancel</button></div>
  </form>
  <div class="panel">
    <p v-if="!list.length" class="muted">No discount codes yet. Make one for Eid, Black Friday or loyal customers.</p>
    <div class="scroll" v-else>
      <table class="tbl stack">
        <thead><tr><th>Code</th><th>Discount</th><th>Used</th><th>Expires</th><th>Status</th><th></th></tr></thead>
        <tbody><tr v-for="c in list" :key="c.id">
          <td data-l="Code"><b>{{ c.code }}</b></td><td data-l="Discount">{{ desc(c) }}</td><td data-l="Used">{{ c.used }}{{ c.max_uses ? ' / ' + c.max_uses : '' }}</td>
          <td data-l="Expires">{{ c.expires_at || 'Never' }}</td><td data-l="Status"><span class="badge" :class="c.is_active ? 'ok' : 'mute'">{{ c.is_active ? 'Active' : 'Off' }}</span></td>
          <td><div class="acts"><button class="btn ghost sm" @click="edit(c)">Edit</button><button class="btn danger sm" @click="del(c)">Delete</button></div></td>
        </tr></tbody>
      </table>
    </div>
  </div>
</template>
