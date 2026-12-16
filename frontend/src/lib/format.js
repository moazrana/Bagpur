import { useShop } from '../stores/shop'

export function money(n) {
  const cur = useShop().settings.currency || 'Rs'
  return `${cur} ${Math.round(Number(n) || 0).toLocaleString('en-US')}`
}

export const pct = (p) => (p.compare_price > p.price ? Math.round((1 - p.price / p.compare_price) * 100) : 0)

const SW = { black: '#1b1b1b', brown: '#6b3f22', 'dark brown': '#4a2a17', tan: '#c98b55', cognac: '#9a4f22', chestnut: '#7b3b1d', burgundy: '#6b1d26', oxblood: '#4a1219', olive: '#5c5a2e', navy: '#1f2a44', grey: '#7a7a7a', gray: '#7a7a7a', beige: '#d8c3a5', camel: '#c19a6b', white: '#f3f3f3', red: '#9e1b1b', green: '#2e5a3a', blue: '#2a4b7c', honey: '#c88a3a', mustard: '#c9a227', pink: '#d79aa2', maroon: '#5a1420', mahogany: '#4e1f16' }
export const swatch = (n) => SW[String(n).trim().toLowerCase()] || '#9a7b66'

export const STATUS = {
  pending: { label: 'Order received', tone: 'warn' },
  confirmed: { label: 'Confirmed', tone: 'info' },
  shipped: { label: 'On the way', tone: 'info' },
  delivered: { label: 'Delivered', tone: 'ok' },
  cancelled: { label: 'Cancelled', tone: 'bad' },
}

export const fmtDate = (s) => s ? new Date(s).toLocaleString('en-GB', { day: 'numeric', month: 'short', year: 'numeric', hour: '2-digit', minute: '2-digit' }) : ''
