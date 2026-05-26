import type { DataSource, MenuCategory, WaitingTime, AdminStats } from './types'

function notReady(name: string): never {
  throw new Error(
    `[Convex] "${name}" is not available. ` +
    'To use Convex data serving:\n' +
    '  1. Set CONVEX_ENABLED=true in .env\n' +
    '  2. Set CONVEX_URL and CONVEX_DEPLOYMENT in .env\n' +
    '  3. Run `npx convex dev` to deploy your schema\n' +
    '  4. Import your convex client from ../convex/_generated\n' +
    'See https://docs.convex.dev for setup.'
  )
}

export const convexSource: DataSource = {
  async getMenu() {
    notReady('getMenu')
  },

  async getWaitingTime() {
    notReady('getWaitingTime')
  },

  async getAdminStats() {
    notReady('getAdminStats')
  },
}
