import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
    ],

    theme: {
        extend: {
            fontFamily: {
                sans: ['"Plus Jakarta Sans"', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                brand: {
                    50: '#fff5ee',
                    100: '#ffe8d6',
                    200: '#ffcfab',
                    300: '#ffad75',
                    400: '#ff8139',
                    500: '#fb5f12',
                    600: '#ec4608',
                    700: '#c43309',
                    800: '#9b2a10',
                    900: '#7d2610',
                },
                cream: '#fffaf5',
            },
            boxShadow: {
                card: '0 1px 2px rgba(28,25,23,.04), 0 8px 24px -8px rgba(28,25,23,.10)',
                lift: '0 2px 4px rgba(28,25,23,.05), 0 18px 40px -12px rgba(28,25,23,.18)',
            },
            keyframes: {
                'fade-up': { '0%': { opacity: 0, transform: 'translateY(8px)' }, '100%': { opacity: 1, transform: 'translateY(0)' } },
                pulseRing: { '0%': { boxShadow: '0 0 0 0 rgba(251,95,18,.45)' }, '100%': { boxShadow: '0 0 0 12px rgba(251,95,18,0)' } },
            },
            animation: {
                'fade-up': 'fade-up .35s ease-out both',
                'pulse-ring': 'pulseRing 1.6s ease-out infinite',
            },
        },
    },

    plugins: [forms],
};
