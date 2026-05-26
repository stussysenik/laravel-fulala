export interface MenuCategory {
  id: number
  name: string
  name_local: string | null
  name_chinese: string | null
  slug: string
  sort_order: number
  is_active: boolean
  menu_items: MenuItem[]
}

export interface MenuItem {
  id: number
  category_id: number
  name: string
  name_local: string | null
  name_chinese: string | null
  description: string | null
  price: number
  price_tiers: PriceTier[] | null
  is_available: boolean
  is_featured: boolean
  is_gluten_free: boolean
  is_sweet: boolean
  item_code: string | null
  dietary_tags: string[]
  allergen_codes: string[]
  sort_order: number
  image_url: string | null
}

export interface PriceTier {
  quantity: number
  price: number
}

export interface WaitingTime {
  active_orders: number
  estimated_wait_min: number
  estimated_wait_max: number
  status: 'quiet' | 'steady' | 'busy'
  recent_avg_min: number | null
  updated_at: string
}

export interface AdminStats {
  orders_today: number
  pending_orders: number
  reservations_today: number
  active_tables: number
  menu_items: number
}

export interface DataSource {
  getMenu(): Promise<{ categories: MenuCategory[]; layout?: string }>
  getWaitingTime(): Promise<WaitingTime>
  getAdminStats(): Promise<AdminStats>
}
