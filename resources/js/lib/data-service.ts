import { laravelSource } from './data-sources/laravel'
import { convexSource } from './data-sources/convex'
import type { DataSource, MenuCategory, WaitingTime, AdminStats } from './data-sources/types'

let convexEnabled = false

export function setConvexEnabled(enabled: boolean): void {
  convexEnabled = enabled
}

export function isConvexEnabled(): boolean {
  return convexEnabled
}

function source(): DataSource {
  return convexEnabled ? convexSource : laravelSource
}

export async function getMenu(): Promise<{ categories: MenuCategory[]; layout?: string }> {
  return source().getMenu()
}

export async function getWaitingTime(): Promise<WaitingTime> {
  return source().getWaitingTime()
}

export async function getAdminStats(): Promise<AdminStats> {
  return source().getAdminStats()
}
