/** @type {import('tailwindcss').Config} */
export default {
    darkMode: 'class',
    content: [
        './resources/views/**/*.blade.php',
        './resources/js/**/*.js',
    ],
    theme: {
        extend: {
            fontFamily: {
                sans: ['Inter', 'ui-sans-serif', 'system-ui', '-apple-system', 'sans-serif'],
                cairo: ['Cairo', 'sans-serif'],
            },
            colors: {
                primary: 'hsl(var(--sg-primary) / <alpha-value>)',
                'primary-hover': 'hsl(var(--sg-primary-hover) / <alpha-value>)',
                background: 'hsl(var(--sg-background) / <alpha-value>)',
                foreground: 'hsl(var(--sg-foreground) / <alpha-value>)',
                card: 'hsl(var(--sg-card) / <alpha-value>)',
                'card-foreground': 'hsl(var(--sg-card-foreground) / <alpha-value>)',
                muted: 'hsl(var(--sg-muted) / <alpha-value>)',
                'muted-foreground': 'hsl(var(--sg-muted-foreground) / <alpha-value>)',
                border: 'hsl(var(--sg-border) / <alpha-value>)',
                input: 'hsl(var(--sg-input) / <alpha-value>)',
                ring: 'hsl(var(--sg-ring) / <alpha-value>)',
                sidebar: 'hsl(var(--sg-sidebar) / <alpha-value>)',
                'sidebar-foreground': 'hsl(var(--sg-sidebar-foreground) / <alpha-value>)',
                'sidebar-border': 'hsl(var(--sg-sidebar-border) / <alpha-value>)',
                'sidebar-accent': 'hsl(var(--sg-sidebar-accent) / <alpha-value>)',
                header: 'hsl(var(--sg-header) / <alpha-value>)',
                success: 'hsl(var(--sg-success) / <alpha-value>)',
                warning: 'hsl(var(--sg-warning) / <alpha-value>)',
                destructive: 'hsl(var(--sg-destructive) / <alpha-value>)',
                info: 'hsl(var(--sg-info) / <alpha-value>)',
                accent: 'hsl(var(--sg-accent) / <alpha-value>)',
                popover: 'hsl(var(--sg-popover) / <alpha-value>)',
            },
            borderRadius: {
                sm: '8px',
                DEFAULT: '14px',
                md: '12px',
                lg: '14px',
                xl: '20px',
                '2xl': '28px',
                full: '9999px',
            },
            spacing: {
                'sidebar': 'var(--sg-sidebar-width)',
                'header': 'var(--sg-header-height)',
            },
            height: {
                header: 'var(--sg-header-height)',
            },
            width: {
                sidebar: 'var(--sg-sidebar-width)',
                'sidebar-collapsed': 'var(--sg-sidebar-collapsed-width)',
            },
            boxShadow: {
                xs: '0 1px 2px 0 rgb(0 0 0 / 0.03)',
                sm: '0 1px 3px 0 rgb(0 0 0 / 0.04), 0 1px 2px -1px rgb(0 0 0 / 0.03)',
                elevation: '0 4px 8px rgba(0,0,0,0.05), 0 2px 4px rgba(0,0,0,0.03)',
            },
            fontSize: {
                '2xs': '0.6875rem',
                xs: '0.8125rem',
                sm: '0.8125rem',
                base: '0.875rem',
                lg: '1rem',
                xl: '1.125rem',
                '2xl': '1.375rem',
                '3xl': '1.75rem',
                '4xl': '2.25rem',
            },
            keyframes: {
                'fade-in': {
                    from: { opacity: '0' },
                    to: { opacity: '1' },
                },
                'fade-in-up': {
                    from: { opacity: '0', transform: 'translateY(8px)' },
                    to: { opacity: '1', transform: 'translateY(0)' },
                },
                'slide-in-left': {
                    from: { opacity: '0', transform: 'translateX(-16px)' },
                    to: { opacity: '1', transform: 'translateX(0)' },
                },
                'slide-in-right': {
                    from: { opacity: '0', transform: 'translateX(16px)' },
                    to: { opacity: '1', transform: 'translateX(0)' },
                },
                shimmer: {
                    '0%': { backgroundPosition: '-200% 0' },
                    '100%': { backgroundPosition: '200% 0' },
                },
            },
            animation: {
                'fade-in': 'fade-in 0.2s ease-out',
                'fade-in-up': 'fade-in-up 0.3s ease-out',
                'slide-in-left': 'slide-in-left 0.3s ease-out',
                'slide-in-right': 'slide-in-right 0.3s ease-out',
                shimmer: 'shimmer 1.5s ease-in-out infinite',
            },
        },
    },
    plugins: [
        require('@tailwindcss/forms')({ strategy: 'class' }),
    ],
};
