import axios from 'axios'

// In dev, Vite proxies /api -> http://127.0.0.1:8000 (see vite.config.js).
// In production set VITE_API_BASE to the deployed Laravel URL.
const api = axios.create({
  baseURL: (import.meta.env.VITE_API_BASE ?? '') + '/api',
  headers: { Accept: 'application/json' },
})

export default api
