import type { DataSource, MenuCategory, WaitingTime, AdminStats } from './types'

const BASE = ''

async function fetchJson<T>(url: string): Promise<T> {
  const res = await fetch(url)
  if (!res.ok) throw new Error(`Laravel fetch failed: ${url} — ${res.status}`)
  return res.json()
}

export const laravelSource: DataSource = {
  async getMenu() {
    const data = await fetchJson<{ categories: MenuCategory[] }>(`${BASE}/api/menu`)
    return { categories: data.categories }
  },

  async getWaitingTime() {
    return fetchJson<WaitingTime>(`${BASE}/api/waiting-time`)
  },

  async getAdminStats() {
    const data = await fetchJson<AdminStats>(`${BASE}/admin/api/stats`)
    return data
  },
}
