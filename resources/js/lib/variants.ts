import { cva } from '../lib/cva'

export const btn = cva(
  'inline-flex items-center justify-center fw600 no-underline cursor-pointer select-none transition-all duration-200 tracking-wide border-none',
  {
    variants: {
      variant: {
        primary: 'bg-#EF4136 text-white hover:bg-#C62828 active:bg-#B71C1C',
        outline: 'border-2 border-#EF4136 text-#EF4136 bg-transparent hover:bg-#EF4136 hover:text-white active:bg-#C62828',
        ghost: 'text-#5C3D2E bg-transparent hover:bg-#FCEBDC',
        danger: 'bg-red-500 text-white hover:bg-red-600',
        white: 'bg-white text-#EF4136 hover:bg-white/90',
      },
      size: {
        sm: 'text-xs px-3 py-1.5 rd-md',
        md: 'text-sm px-5 py-2.5 rd-lg',
        lg: 'text-base px-6 py-3 rd-lg',
        xl: 'text-lg px-8 py-4 rd-lg',
      },
    },
    defaultVariants: { variant: 'primary', size: 'md' },
  }
)

export const card = cva('bg-white rd-lg border border-#F5F0EB transition-shadow', {
  variants: {
    padding: {
      sm: 'p-3',
      md: 'p-5',
      lg: 'p-6',
    },
    shadow: {
      none: '',
      sm: 'shadow-sm',
      md: 'shadow-sm hover:shadow-md',
      lg: 'shadow-md hover:shadow-lg',
    },
  },
  defaultVariants: { padding: 'md', shadow: 'none' },
})

export const badge = cva('inline-block rd-full text-xs leading-none fw600', {
  variants: {
    variant: {
      pending: 'bg-amber-100 text-amber-800',
      confirmed: 'bg-emerald-100 text-emerald-800',
      cancelled: 'bg-red-100 text-red-800',
      ready: 'bg-orange-100 text-orange-800',
      preparing: 'bg-violet-100 text-violet-800',
      served: 'bg-teal-100 text-teal-800',
      completed: 'bg-stone-100 text-stone-600',
      active: 'bg-emerald-100 text-emerald-800',
      default: 'bg-stone-100 text-stone-600',
    },
    size: {
      sm: 'px-2 py-0.5 text-2xs',
      md: 'px-2.5 py-1 text-xs',
    },
  },
  defaultVariants: { variant: 'default', size: 'md' },
})

export const tag = cva('inline-block rd-md text-xs fw500', {
  variants: {
    variant: {
      neutral: 'bg-#FCEBDC text-#5C3D2E',
      brand: 'bg-#FEE2E2 text-#EF4136',
      gf: 'bg-emerald-50 text-emerald-700',
      info: 'bg-sky-50 text-sky-700',
    },
  },
  defaultVariants: { variant: 'neutral' },
})

export const tab = cva('border-none bg-transparent text-sm cursor-pointer transition-all fw500', {
  variants: {
    state: {
      active: 'bg-#EF4136 text-white rd-md px-4 py-2',
      inactive: 'bg-#FCEBDC text-#5C3D2E hover:bg-#EF4136/15 rd-md px-4 py-2',
    },
  },
})

export const input = cva(
  'w-full border rd-lg px-4 py-3 bg-white text-sm transition-all placeholder:text-#A8A29E focus:outline-none',
  {
    variants: {
      state: {
        default: 'border-#E7E5E4 focus:border-#EF4136 focus:ring-2 focus:ring-#EF4136/10',
        error: 'border-red-400 focus:border-red-500 focus:ring-2 focus:ring-red-500/10',
      },
    },
    defaultVariants: { state: 'default' },
  }
)

export const toast = cva('fixed top-5 right-5 z-100 p-4 rd-lg shadow-lg text-sm animate fadeIn', {
  variants: {
    variant: {
      success: 'bg-emerald-500 text-white',
      error: 'bg-red-500 text-white',
      info: 'bg-sky-500 text-white',
    },
  },
  defaultVariants: { variant: 'success' },
})
