<script setup>
import { computed, onMounted, reactive, ref } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import { api } from '../../lib/api'
import BagPic from '../../components/BagPic.vue'

const route = useRoute()
const router = useRouter()
const isNew = computed(() => !route.params.id)
const f = reactive({ name: '', category: '', line: 'leather', pattern: '', price: '', compare_price: '', stock: 5, description: '', materials: '', dimensions: '', colors: '', features: '', art: 'satchel', tone: '#8a4a26', is_featured: false, is_premium: false, is_active: true })
const images = ref([])
const queued = ref([])
const cats = ref([])
const msg = ref('')
const err = ref('')
const busy = ref(false)
const upMsg = ref('')

onMounted(async () => {
  try {
    const all = await api('/admin/products', { admin: true })
    cats.value = [...new Set(all.map((p) => p.category))]
    if (!isNew.value) {
      const p = await api('/admin/products/' + route.params.id, { admin: true })
      Object.assign(f, { ...p, compare_price: p.compare_price || '', colors: (p.colors || []).join(', '), features: (p.features || []).join('\n') })
      images.value = p.images
    }
  } catch (e) { err.value = e.message }
})

async function shrink(file) {
  try {
    const bm = await createImageBitmap(file); const m = 1600, k = Math.min(1, m / Math.max(bm.width, bm.height))
    if (k === 1 && file.size < 1.5e6) return file
    const c = document.createElement('canvas'); c.width = Math.round(bm.width * k); c.height = Math.round(bm.height * k)
    c.getContext('2d').drawImage(bm, 0, 0, c.width, c.height)
    const b = await new Promise((r) => c.toBlob((x) => r(x || file), 'image/jpeg', 0.86))
    return new File([b], file.name.replace(/\.\w+$/, '') + '.jpg', { type: 'image/jpeg' })
  } catch { return file }
}
async function pick(files) {
  files = [...files].filter((x) => /^image\/(jpeg|png|webp)$/.test(x.type))
  if (!files.length) { upMsg.value = 'Choose JPG, PNG or WebP photos.'; return }
  upMsg.value = 'Preparing photos…'
  const ready = await Promise.all(files.map(shrink))
  if (isNew.value) { queued.value.push(...ready.map((x) => ({ file: x, url: URL.createObjectURL(x) }))); upMsg.value = 'Photos will upload when you save.'; return }
  await upload(route.params.id, ready)
}
async function upload(id, files) {
  const fd = new FormData(); files.forEach((x) => fd.append('images[]', x))
  upMsg.value = `Uploading ${files.length} photo${files.length > 1 ? 's' : ''}…`
  try { const p = await api(`/admin/products/${id}/images`, { method: 'POST', admin: true, form: fd }); images.value = p.images; upMsg.value = 'Photos uploaded.' } catch (e) { upMsg.value = e.message; throw e }
}
async function delImg(im) { try { images.value = (await api(`/admin/products/${route.params.id}/images/${im.id}`, { method: 'DELETE', admin: true })).images } catch (e) { upMsg.value = e.message } }
async function cover(im) { try { images.value = (await api(`/admin/products/${route.params.id}/images/${im.id}/cover`, { method: 'POST', admin: true })).images } catch (e) { upMsg.value = e.message } }
const onDrop = (e) => pick(e.dataTransfer.files)

async function save() {
  err.value = ''; msg.value = ''
  if (!f.name.trim() || !(Number(f.price) > 0)) { err.value = 'A name and a price are needed.'; return }
  if (f.compare_price && Number(f.compare_price) <= Number(f.price)) { err.value = 'The old price must be higher than the price, or left empty.'; return }
  busy.value = true
  const body = { ...f, price: Number(f.price), compare_price: Number(f.compare_price) || 0, stock: Math.max(0, Math.round(Number(f.stock) || 0)),
    colors: f.colors.split(',').map((s) => s.trim()).filter(Boolean), features: f.features.split('\n').map((s) => s.trim()).filter(Boolean) }
  try {
    const p = await api(isNew.value ? '/admin/products' : '/admin/products/' + route.params.id, { method: isNew.value ? 'POST' : 'PUT', admin: true, body })
    if (isNew.value && queued.value.length) { try { await upload(p.id, queued.value.map((q) => q.file)) } catch {} }
    router.push('/admin/products')
  } catch (e) { err.value = e.message }
  busy.value = false
}
</script>

<template>
  <router-link to="/admin/products" class="link">← All products</router-link>
  <div class="ahead"><h1>{{ isNew ? 'Add a bag' : 'Edit ' + f.name }}</h1></div>
  <form class="panel form" @submit.prevent="save" novalidate>
    <div class="f2">
      <label>Collection<select v-model="f.line"><option value="leather">Leather bags (genuine leather)</option><option value="local">Local bags (ralli, ajrak, truck art, jute…)</option></select></label>
      <span></span>
    </div>
    <div class="f2">
      <label>Bag name<input v-model="f.name" maxlength="120" placeholder="e.g. Heritage Satchel" /></label>
      <label>Type<input v-model="f.category" maxlength="60" list="acats" placeholder="Satchel, Tote, Backpack…" /><datalist id="acats"><option v-for="c in cats" :key="c" :value="c" /></datalist></label>
    </div>
    <div class="f3">
      <label>Price (Rs)<input v-model="f.price" type="number" min="1" inputmode="numeric" /></label>
      <label>Old price <span class="hint">optional, shows a sale tag</span><input v-model="f.compare_price" type="number" min="0" inputmode="numeric" /></label>
      <label>In stock<input v-model="f.stock" type="number" min="0" inputmode="numeric" /></label>
    </div>
    <label>Description<textarea v-model="f.description" maxlength="3000" placeholder="What makes this bag special? Who is it for?"></textarea></label>
    <div class="f2">
      <label>Materials<input v-model="f.materials" maxlength="250" placeholder="Full-grain cowhide, brass hardware, cotton lining" /></label>
      <label>Size<input v-model="f.dimensions" maxlength="120" placeholder="38 × 28 × 12 cm" /></label>
    </div>
    <label>Colours <span class="hint">separate with commas, e.g. Cognac, Dark brown, Black</span><input v-model="f.colors" maxlength="400" /></label>
    <label>Highlights <span class="hint">one per line</span><textarea v-model="f.features" placeholder="Fits a 15-inch laptop&#10;Inner zip pocket"></textarea></label>
    <div>
      <p style="font-weight:600;font-size:14px;margin-bottom:6px">Photos <span class="hint">the first photo is the cover</span></p>
      <div class="imgs">
        <figure v-for="(im, i) in images" :key="im.id"><img :src="im.url" :alt="`Photo ${i + 1}`" /><div><button type="button" v-if="i" @click="cover(im)">Make cover</button><button type="button" v-else disabled>Cover</button><button type="button" @click="delImg(im)" aria-label="Remove photo">✕</button></div></figure>
        <figure v-for="(q, i) in queued" :key="q.url"><img :src="q.url" alt="New photo" /><div><button type="button" @click="queued.splice(i, 1)">Remove</button></div></figure>
      </div>
      <div class="drop" style="margin-top:10px" @dragover.prevent @drop.prevent="onDrop">
        <span class="muted">Drop photos here, or</span>
        <label class="btn dark sm" style="display:inline-flex">Choose photos<input type="file" accept="image/jpeg,image/png,image/webp" multiple style="display:none" @change="pick($event.target.files); $event.target.value = ''" /></label>
        <span class="hint">{{ upMsg }}</span>
      </div>
    </div>
    <div class="f3" style="align-items:end;grid-template-columns:repeat(auto-fit,minmax(170px,1fr))">
      <label>Drawing if there's no photo<select v-model="f.art"><option value="satchel">Satchel</option><option value="tote">Tote</option><option value="backpack">Backpack</option><option value="crossbody">Crossbody</option><option value="duffel">Duffel</option><option value="clutch">Clutch / wallet</option></select></label>
      <label>Colour for the drawing<input v-model="f.tone" type="color" style="height:48px;padding:4px" /></label>
      <label>Print for the drawing<select v-model="f.pattern"><option value="">Plain (leather)</option><option value="ralli">Ralli patchwork</option><option value="ajrak">Ajrak</option><option value="truck">Truck art</option><option value="jute">Jute weave</option><option value="kilim">Kilim</option></select></label>
      <div class="th" style="width:90px;height:90px"><BagPic :art="f.art" :tone="f.tone" :pattern="f.pattern" alt="Preview" /></div>
    </div>
    <label class="check"><input type="checkbox" v-model="f.is_featured" /> Bestseller (shows first and on the home page)</label>
    <label class="check"><input type="checkbox" v-model="f.is_premium" /> Premium (gold tag, Premium filter, home page spotlight)</label>
    <label class="check"><input type="checkbox" v-model="f.is_active" /> Show in the shop</label>
    <p class="err" v-if="err">{{ err }}</p>
    <div class="ctas"><button class="btn gold" :disabled="busy">{{ busy ? 'Saving…' : 'Save bag' }}</button><router-link class="btn ghost" to="/admin/products">Cancel</router-link></div>
  </form>
</template>
