// Hand-drawn leather bag illustrations, used when a bag has no photo.
const sh = (hex, a) => {
  let h = (hex || '#8a4a26').replace('#', ''); if (h.length === 3) h = [...h].map((x) => x + x).join('')
  let n = parseInt(h, 16); if (isNaN(n)) n = 0x8a4a26
  let r = n >> 16, g = (n >> 8) & 255, b = n & 255
  const f = a < 0 ? 0 : 255, t = Math.abs(a)
  r = Math.round((f - r) * t + r); g = Math.round((f - g) * t + g); b = Math.round((f - b) * t + b)
  return `rgb(${r},${g},${b})`
}
const BRASS = '#d9a43a', BR2 = '#a8761f'
const ARTS = ['satchel', 'tote', 'backpack', 'crossbody', 'duffel', 'clutch']
let seq = 0

// Prints for local bags (ralli patchwork, ajrak block print, truck art, jute weave, kilim).
const PATTERNS = ['ralli', 'ajrak', 'truck', 'jute', 'kilim']
function patternDef(pat, id, base) {
  const P = (w, h, body) => `<pattern id="${id}" width="${w}" height="${h}" patternUnits="userSpaceOnUse">${body}</pattern>`
  const dk = sh(base, -0.4), lt = sh(base, 0.5)
  if (pat === 'ralli') return P(48, 48, `<rect width="48" height="48" fill="#f1e4c8"/><path d="M0 0h24v24H0z" fill="#b8322a"/><path d="M24 24h24v24H24z" fill="#23395b"/><path d="M24 0h24L24 24z" fill="#e0a526"/><path d="M0 48V24l24 24z" fill="#1d1412"/><path d="M6 6h12v12H6z" fill="none" stroke="#f1e4c8" stroke-width="2" stroke-dasharray="3 3"/><path d="M30 30h12v12H30z" fill="none" stroke="#e0a526" stroke-width="2" stroke-dasharray="3 3"/><path d="M0 24h48M24 0v48" stroke="#f1e4c8" stroke-width="1.6" stroke-dasharray="4 3"/>`)
  if (pat === 'ajrak') return P(40, 40, `<rect width="40" height="40" fill="${base}"/><rect x="2" y="2" width="36" height="36" fill="none" stroke="${dk}" stroke-width="3"/><path d="M20 6l4 10 10 4-10 4-4 10-4-10-10-4 10-4z" fill="#8e1b1b"/><path d="M20 11l2.4 6.6L29 20l-6.6 2.4L20 29l-2.4-6.6L11 20l6.6-2.4z" fill="#f3eadb"/><circle cx="20" cy="20" r="2.6" fill="#1d1412"/><circle cx="2" cy="2" r="2.4" fill="#f3eadb"/><circle cx="38" cy="2" r="2.4" fill="#f3eadb"/><circle cx="2" cy="38" r="2.4" fill="#f3eadb"/><circle cx="38" cy="38" r="2.4" fill="#f3eadb"/>`)
  if (pat === 'truck') return P(56, 56, `<rect width="56" height="56" fill="${base}"/><g transform="translate(16 16)"><circle r="9" fill="#f4c430"/><circle cx="0" cy="-10" r="6" fill="#e8467c"/><circle cx="10" cy="0" r="6" fill="#e8467c"/><circle cx="0" cy="10" r="6" fill="#e8467c"/><circle cx="-10" cy="0" r="6" fill="#e8467c"/><circle r="4" fill="#f4c430"/></g><g transform="translate(44 44)"><circle r="7" fill="#ff7a1a"/><circle r="3" fill="#fff3c4"/></g><path d="M34 10c6 2 8 8 14 6M6 40c4-4 10-2 12 4" stroke="#7bd389" stroke-width="3" fill="none" stroke-linecap="round"/><path d="M0 54h56" stroke="#f4c430" stroke-width="3"/><path d="M0 54h56" stroke="#e8467c" stroke-width="1.4" stroke-dasharray="4 4"/>`)
  if (pat === 'jute') return P(12, 12, `<rect width="12" height="12" fill="${base}"/><path d="M0 3h12M0 9h12" stroke="${lt}" stroke-width="3" opacity=".55"/><path d="M3 0v12M9 0v12" stroke="${dk}" stroke-width="2.4" opacity=".45"/>`)
  if (pat === 'kilim') return P(60, 44, `<rect width="60" height="44" fill="${base}"/><path d="M0 0h60v6H0zM0 38h60v6H0z" fill="#1d1412"/><path d="M30 8l14 14-14 14-14-14z" fill="#e0a526"/><path d="M30 14l8 8-8 8-8-8z" fill="#f3eadb"/><path d="M30 18l4 4-4 4-4-4z" fill="#23395b"/><path d="M0 8l14 14L0 36zM60 8L46 22l14 14z" fill="${dk}"/><path d="M0 3h60M0 41h60" stroke="#f3eadb" stroke-width="1.5" stroke-dasharray="5 5"/>`)
  return ''
}

export function bagInner(art, tone, pattern = '') {
  art = ARTS.includes(art) ? art : 'satchel'
  const t = /^#[0-9a-f]{3,6}$/i.test(tone || '') ? tone : '#8a4a26', id = 'g' + (++seq)
  const base = sh(t, 0), dk = sh(t, -0.32), dkr = sh(t, -0.5), lt = sh(t, 0.22)
  const st = `stroke="${sh(t, 0.45)}" stroke-width="2" stroke-dasharray="6 5" fill="none" stroke-linecap="round"`
  const grad = `<defs><linearGradient id="${id}" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="${lt}"/><stop offset=".55" stop-color="${base}"/><stop offset="1" stop-color="${dk}"/></linearGradient></defs>`
  const shadow = `<ellipse cx="200" cy="338" rx="150" ry="14" fill="#000" opacity=".18"/>`
  const buckle = (x, y) => `<rect x="${x - 14}" y="${y}" width="28" height="22" rx="4" fill="none" stroke="${BRASS}" stroke-width="5"/><rect x="${x - 2}" y="${y + 2}" width="4" height="18" fill="${BR2}"/>`
  const rivet = (x, y) => `<circle cx="${x}" cy="${y}" r="6" fill="${BRASS}"/><circle cx="${x - 2}" cy="${y - 2}" r="2" fill="#fff5c8" opacity=".8"/>`
  let d = ''
  if (art === 'tote') d = `${shadow}<path d="M120 140 C118 40 282 40 280 140" fill="none" stroke="${dkr}" stroke-width="16" stroke-linecap="round"/><path d="M60 128 L340 128 L360 318 Q361 332 346 332 L54 332 Q39 332 40 318 Z" fill="url(#${id})"/><path d="M260 128 L340 128 L360 318 Q361 332 346 332 L290 332 Z" fill="${dk}" opacity=".55"/><path d="M60 128 L340 128 L342 146 L58 146 Z" fill="${lt}" opacity=".55"/><path d="M140 140 C138 58 262 58 260 140" fill="none" stroke="${dk}" stroke-width="16" stroke-linecap="round"/><path d="M140 140 C138 58 262 58 260 140" fill="none" stroke="${lt}" stroke-width="3" opacity=".5" stroke-linecap="round"/><path d="M64 156 L336 156" ${st}/><path d="M66 318 L334 318" ${st}/>${rivet(140, 158)}${rivet(260, 158)}`
  else if (art === 'backpack') d = `${shadow}<path d="M120 120 L96 300" stroke="${dkr}" stroke-width="18" stroke-linecap="round"/><path d="M280 120 L304 300" stroke="${dkr}" stroke-width="18" stroke-linecap="round"/><path d="M170 70 C170 30 230 30 230 70" fill="none" stroke="${dk}" stroke-width="12"/><rect x="110" y="64" width="180" height="270" rx="44" fill="url(#${id})"/><path d="M250 70 Q290 76 290 110 L290 290 Q290 334 250 334 Z" fill="${dk}" opacity=".5"/><path d="M110 120 Q110 64 160 64 L240 64 Q290 64 290 120 L290 190 Q200 214 110 190 Z" fill="${lt}" opacity=".35"/><path d="M110 190 Q200 214 290 190" fill="none" stroke="${dkr}" stroke-width="3"/><path d="M118 200 Q200 222 282 200" ${st}/><rect x="140" y="236" width="120" height="80" rx="16" fill="${dk}"/><path d="M148 248 H252" ${st}/>${buckle(170, 176)}${buckle(230, 176)}`
  else if (art === 'crossbody') d = `<ellipse cx="200" cy="320" rx="110" ry="11" fill="#000" opacity=".18"/><path d="M120 170 C60 40 340 40 280 170" fill="none" stroke="${dkr}" stroke-width="9"/><rect x="104" y="160" width="192" height="150" rx="22" fill="url(#${id})"/><path d="M104 182 Q104 160 126 160 L274 160 Q296 160 296 182 L296 250 Q200 270 104 250 Z" fill="${dk}"/><path d="M104 182 Q104 160 126 160 L274 160 Q296 160 296 182 L296 196 L104 196 Z" fill="${lt}" opacity=".3"/><path d="M114 244 Q200 262 286 244" ${st}/><rect x="186" y="236" width="28" height="30" rx="6" fill="${BRASS}"/><rect x="194" y="244" width="12" height="12" rx="2" fill="${BR2}"/>${rivet(120, 168)}${rivet(280, 168)}`
  else if (art === 'duffel') d = `${shadow}<path d="M60 220 C40 60 360 60 340 220" fill="none" stroke="${dkr}" stroke-width="7"/><path d="M140 160 C140 92 260 92 260 160" fill="none" stroke="${dk}" stroke-width="16" stroke-linecap="round"/><path d="M70 150 L330 150 Q378 150 378 236 Q378 324 330 324 L70 324 Q22 324 22 236 Q22 150 70 150 Z" fill="url(#${id})"/><ellipse cx="66" cy="237" rx="34" ry="78" fill="${dk}"/><ellipse cx="334" cy="237" rx="34" ry="78" fill="${dkr}" opacity=".8"/><path d="M90 158 L310 158" stroke="${dkr}" stroke-width="6"/><path d="M90 158 L310 158" stroke="${BRASS}" stroke-width="2" stroke-dasharray="3 3"/><path d="M100 300 L300 300" ${st}/>${rivet(140, 166)}${rivet(260, 166)}`
  else if (art === 'clutch') d = `<ellipse cx="200" cy="296" rx="150" ry="12" fill="#000" opacity=".18"/><rect x="54" y="140" width="292" height="150" rx="16" fill="url(#${id})"/><path d="M54 156 Q54 140 70 140 L330 140 Q346 140 346 156 L200 236 Z" fill="${dk}"/><path d="M60 150 L200 228 L340 150" ${st}/><path d="M70 276 L330 276" ${st}/><circle cx="200" cy="230" r="13" fill="${BRASS}"/><circle cx="196" cy="226" r="4" fill="#fff5c8" opacity=".8"/>`
  else d = `${shadow}<path d="M150 130 C150 60 250 60 250 130" fill="none" stroke="${dk}" stroke-width="14" stroke-linecap="round"/><rect x="56" y="118" width="288" height="214" rx="26" fill="url(#${id})"/><path d="M300 118 Q344 118 344 160 L344 300 Q344 332 312 332 L290 332 Z" fill="${dk}" opacity=".45"/><path d="M56 146 Q56 118 84 118 L316 118 Q344 118 344 146 L344 222 Q344 250 316 250 L84 250 Q56 250 56 222 Z" fill="${dk}"/><path d="M56 146 Q56 118 84 118 L316 118 Q344 118 344 146 L344 162 L56 162 Z" fill="${lt}" opacity=".35"/><path d="M70 236 Q70 240 84 240 L316 240 Q330 240 330 230" ${st}/><path d="M68 318 L332 318" ${st}/><rect x="122" y="200" width="18" height="92" rx="4" fill="${dkr}"/><rect x="260" y="200" width="18" height="92" rx="4" fill="${dkr}"/>${buckle(131, 232)}${buckle(269, 232)}${rivet(150, 130)}${rivet(250, 130)}`
  if (PATTERNS.includes(pattern)) {
    const pid = 'p' + id, shade = 's' + id
    const pdef = patternDef(pattern, pid, t)
    const sdef = `<linearGradient id="${shade}" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#fff" stop-opacity=".22"/><stop offset=".5" stop-color="#fff" stop-opacity="0"/><stop offset="1" stop-color="#000" stop-opacity=".35"/></linearGradient>`
    // repaint the bag body (the shape filled with the gradient) with the print, then shade it so it still looks 3D
    d = d.replace(new RegExp(`<(path|rect)([^>]*?)fill="url\\(#${id}\\)"([^>]*)/>`), (m, tag, a, b) => `${m}<${tag}${a}fill="url(#${pid})"${b}/><${tag}${a}fill="url(#${shade})"${b}/>`)
    return grad.replace('</defs>', pdef + sdef + '</defs>') + d
  }
  return grad + d
}

export const bagSVG = (art, tone, label = 'Bag drawing', pattern = '') =>
  `<svg viewBox="0 0 400 360" role="img" aria-label="${String(label).replace(/[<>"&']/g, '')}">${bagInner(art, tone, pattern)}</svg>`

export const ART_FOR = { Satchel: 'satchel', Tote: 'tote', Backpack: 'backpack', Crossbody: 'crossbody', Travel: 'duffel', Duffel: 'duffel', Clutch: 'clutch', Wallet: 'clutch', 'Shoulder bag': 'tote', Shopper: 'tote' }

// A flat square of a local print, for the craft tiles on the home page.
export const patternSwatch = (pattern, tone, label = '') => {
  const id = 'w' + (++seq)
  return `<svg viewBox="0 0 120 120" role="img" aria-label="${String(label).replace(/[<>"&']/g, '')}"><defs>${patternDef(pattern, id, tone)}</defs><rect width="120" height="120" fill="url(#${id})"/></svg>`
}
