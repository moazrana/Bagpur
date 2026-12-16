import { defineStore } from 'pinia'
import { api } from '../lib/api'
import { useShop } from './shop'

const KEY = 'bagpur-cart-v2'
const load = () => {
  try {
    const v = JSON.parse(localStorage.getItem(KEY) || '[]')
    return Array.isArray(v) ? v.filter((l) => l && Number.isInteger(l.product_id) && l.qty > 0).slice(0, 30) : []
  } catch { return [] }
}
const MAXQ = 20

export const useCart = defineStore('cart', {
  state: () => ({ lines: load(), open: false, coupon: null, lastOrder: null }),
  getters: {
    count: (s) => s.lines.reduce((a, l) => a + l.qty, 0),
    subtotal: (s) => s.lines.reduce((a, l) => a + l.price * l.qty, 0),
    discount() { return this.coupon ? Math.min(this.coupon.discount, this.subtotal) : 0 },
    shipping() {
      const st = useShop().settings, after = this.subtotal - this.discount
      if (!this.lines.length) return 0
      return st.free_shipping_over > 0 && after >= st.free_shipping_over ? 0 : Number(st.shipping_fee) || 0
    },
    total() { return this.subtotal - this.discount + this.shipping },
    toFree() {
      const st = useShop().settings
      return st.free_shipping_over > 0 ? Math.max(0, st.free_shipping_over - (this.subtotal - this.discount)) : 0
    },
    issue(s) {
      const by = {}
      for (const l of s.lines) by[l.product_id] = (by[l.product_id] || 0) + l.qty
      for (const l of s.lines) {
        if (l.stock < 1) return `${l.name} just sold out. Remove it to continue.`
        if (by[l.product_id] > l.stock) return `Only ${l.stock} of ${l.name} left. Lower the quantity to continue.`
      }
      return ''
    },
  },
  actions: {
    save() { try { localStorage.setItem(KEY, JSON.stringify(this.lines)) } catch {} },
    inCart(id) { return this.lines.filter((l) => l.product_id === id).reduce((a, l) => a + l.qty, 0) },
    add(p, color, qty = 1) {
      const max = Math.min(MAXQ, p.stock)
      if (max < 1) { useShop().toast('Sorry, this bag is sold out'); return false }
      const add = Math.min(qty, max - this.inCart(p.id))
      if (add < 1) { useShop().toast(`You already have all ${max} in your cart`); return true }
      const l = this.lines.find((x) => x.product_id === p.id && x.color === (color || ''))
      if (l) l.qty += add
      else this.lines.push({ product_id: p.id, slug: p.slug, name: p.name, price: p.price, color: color || '', qty: add, stock: p.stock, image: p.images?.[0]?.url || '', art: p.art, tone: p.tone, pattern: p.pattern || '', premium: p.is_premium })
      this.save()
      useShop().toast(add < qty ? `Only ${max} available, added ${add}` : 'Added to your cart')
      return true
    },
    setQty(line, qty) {
      const others = this.inCart(line.product_id) - line.qty
      const n = Math.max(1, Math.min(MAXQ, qty))
      if (n > line.qty && n + others > line.stock) { useShop().toast(`Only ${line.stock} available`); return }
      line.qty = n; this.save()
    },
    remove(line) { this.lines = this.lines.filter((l) => l !== line); this.save() },
    clear() { this.lines = []; this.coupon = null; this.save() },
    async refresh() {
      if (!this.lines.length) return
      try {
        const list = await api('/products?limit=100')
        const by = Object.fromEntries(list.map((p) => [p.id, p]))
        this.lines = this.lines.filter((l) => by[l.product_id]).map((l) => {
          const p = by[l.product_id]
          return { ...l, name: p.name, slug: p.slug, price: p.price, stock: p.stock, image: p.images?.[0]?.url || '', art: p.art, tone: p.tone, pattern: p.pattern || '', premium: p.is_premium }
        })
        this.save()
        if (this.coupon) await this.applyCoupon(this.coupon.code).catch(() => { this.coupon = null })
      } catch {}
    },
    async applyCoupon(code) {
      const r = await api('/coupons/check', { method: 'POST', body: { code, subtotal: this.subtotal } })
      this.coupon = r
      return r
    },
  },
})
