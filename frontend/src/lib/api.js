const TOKEN_KEY = 'bagpur-admin-token'

export const adminToken = {
  get: () => { try { return localStorage.getItem(TOKEN_KEY) || '' } catch { return '' } },
  set: (t) => { try { t ? localStorage.setItem(TOKEN_KEY, t) : localStorage.removeItem(TOKEN_KEY) } catch {} },
}

export class ApiError extends Error {
  constructor(message, status, errors) { super(message); this.status = status; this.errors = errors || {} }
}

export async function api(path, { method = 'GET', body, admin = false, form } = {}) {
  const headers = { Accept: 'application/json' }
  if (body !== undefined) headers['Content-Type'] = 'application/json'
  if (admin) headers.Authorization = 'Bearer ' + adminToken.get()
  let res
  try {
    res = await fetch('/api' + path, { method, headers, body: form || (body !== undefined ? JSON.stringify(body) : undefined) })
  } catch {
    throw new ApiError('Could not reach the shop. Check your internet and try again.', 0)
  }
  const data = await res.json().catch(() => ({}))
  if (!res.ok) {
    if (res.status === 401 && admin) { adminToken.set(''); if (!location.pathname.startsWith('/admin/login')) location.href = '/admin/login' }
    const first = data.errors ? Object.values(data.errors)[0]?.[0] : ''
    throw new ApiError(first || data.message || 'Something went wrong. Please try again.', res.status, data.errors)
  }
  return data
}
