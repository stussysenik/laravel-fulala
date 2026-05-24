import { defineConfig, presetWind, presetAttributify, presetIcons, presetTypography } from 'unocss'
import transformerDirectives from '@unocss/transformer-directives'
import transformerVariantGroup from '@unocss/transformer-variant-group'
import transformerCompileClass from '@unocss/transformer-compile-class'

export default defineConfig({
    shortcuts: [
        {
            'btn-base': 'inline-flex items-center justify-center font-600 px-5 py-3 text-base cursor-pointer no-underline transition-all duration-200 tracking-wide select-none border-none',
            'card': 'bg-white rounded-lg p-5 border border-#F5F0EB shadow-sm hover:shadow-md transition-shadow',
            'card-flat': 'bg-white rounded-lg p-5 border border-#F5F0EB',
            'container-main': 'max-w-6xl mx-auto px-4 sm:px-6 lg:px-8',
            'heading-hero': 'f-display text-5xl md:text-7xl lg:text-8xl leading-none text-#EF4136',
            'heading-section': 'f-display text-3xl md:text-4xl leading-tight text-#EF4136',
            'heading-card': 'f-display text-2xl leading-tight text-#5C3D2E',
            'text-body': 'text-base leading-relaxed text-#57534E',
            'text-body-lg': 'text-lg leading-relaxed text-#57534E',
            'footer-base': 'bg-#3E2723 text-white/80 pt-12 pb-8 text-sm',
            'input-field': 'w-full border border-#E7E5E4 rounded-lg px-4 py-3 bg-white text-#1C1917 text-sm focus:border-#EF4136 focus:ring-2 focus:ring-#EF4136/10 focus:outline-none transition-all placeholder:text-#A8A29E',
            'table-header': 'bg-#FCEBDC px-4 py-3 text-left text-xs font-600 text-#5C3D2E uppercase tracking-wider',
            'table-cell': 'px-4 py-3 border-t border-#F5F0EB text-sm',
            'sidebar-link': 'block px-3 py-2.5 rounded-md no-underline text-#57534E text-sm font-500 hover:bg-#FCEBDC hover:text-#5C3D2E transition-colors',
            'sidebar-link-active': 'sidebar-link bg-#FCEBDC text-#EF4136 font-600',
            'admin-layout': 'flex min-h-screen bg-#FFF8F0',
            'sidebar': 'w-64 bg-white border-r border-#F5F0EB flex flex-col min-h-screen',
            'kds-card': 'bg-white rounded-lg p-4 border border-#F5F0EB shadow-sm hover:border-#EF4136/30 hover:shadow-md transition-all cursor-pointer',
            'kds-card-active': 'kds-card border-#EF4136 shadow-md',
            'pos-grid': 'grid gap-4 grid-cols-2 lg:grid-cols-4',
            'menu-grid': 'grid gap-5 grid-cols-1 md:grid-cols-2 lg:grid-cols-3',
            'menu-list-item': 'flex justify-between items-start py-4 border-t border-#F5F0EB',
            'status-tab': 'border-none bg-transparent text-sm cursor-pointer px-4 py-2 rounded-md transition-all font-500',
            'status-tab-active': 'status-tab bg-#EF4136 text-white',
            'status-tab-inactive': 'status-tab bg-#FCEBDC text-#5C3D2E hover:bg-#EF4136/15',
        },
    ],
    theme: {
        fontFamily: {
            sans: ['Outfit', 'Instrument Sans', 'ui-sans-serif', 'system-ui', 'sans-serif'],
            display: ['Chewy', 'cursive'],
            mono: ['SF Mono', 'Fira Code', 'monospace'],
        },
        colors: {
            brand: {
                red: '#EF4136',
                'red-dark': '#C62828',
                'red-light': '#FEE2E2',
                cream: '#FFF8F0',
                orange: '#FCEBDC',
                brown: '#5C3D2E',
                'brown-dark': '#3E2723',
            },
        },
        borderRadius: {
            'none': '0',
            'sm': '4px',
            'md': '6px',
            'lg': '8px',
            'xl': '12px',
        },
        boxShadow: {
            'sm': '0 1px 2px rgba(0,0,0,.04)',
            'md': '0 4px 12px rgba(0,0,0,.06)',
            'lg': '0 8px 24px rgba(0,0,0,.08)',
            'xl': '0 12px 36px rgba(0,0,0,.10)',
        },
        maxWidth: {
            '6xl': '72rem',
            '7xl': '80rem',
        },
        breakpoints: {
            xs: '320px',
            sm: '640px',
            md: '768px',
            lg: '1024px',
            xl: '1280px',
        },
    },
    presets: [
        presetWind(),
        presetAttributify(),
        presetIcons({ scale: 1.2 }),
        presetTypography(),
    ],
    transformers: [
        transformerDirectives(),
        transformerVariantGroup(),
        transformerCompileClass(),
    ],
    content: {
        filesystem: [
            'resources/js/**/*.{svelte,js,ts}',
            'resources/views/**/*.blade.php',
            'vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
            'storage/framework/views/*.php',
        ],
    },
})
