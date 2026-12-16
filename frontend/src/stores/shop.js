import { defineStore } from 'pinia'
import { api } from '../lib/api'

export const useShop = defineStore('shop', {
  state: () => ({
    settings: {
      shop_name: 'BagPur', currency: 'Rs', perks: ['Cash on delivery', 'Nationwide delivery', '7-day easy exchange', 'Handmade, hand-stitched'],
      hero_title: 'Leather that gets better every year you carry it.', hero_lead: '', announcement: '', story: '',
      shipping_fee: 250, free_shipping_over: 10000, cod_enabled: true, categories: [], whatsapp: '',
    },
    loaded: false,
    toastMsg: '',
  }),
  actions: {
    async load() {
      try { this.settings = { ...this.settings, ...(await api('/settings')) } } catch {}
      this.loaded = true
      document.title = `${this.settings.shop_name} | Leather bags and local bags`
    },
    toast(msg) {
      this.toastMsg = msg
      clearTimeout(this._t)
      this._t = setTimeout(() => { this.toastMsg = '' }, 2400)
    },
  },
})
