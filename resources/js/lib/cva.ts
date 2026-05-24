import { cva as cvaBase } from 'class-variance-authority'

type CxConfig = Parameters<typeof cvaBase>[1]

export { type VariantProps } from 'class-variance-authority'

export function cva(base: string, config?: CxConfig) {
  return cvaBase(base, config)
}
