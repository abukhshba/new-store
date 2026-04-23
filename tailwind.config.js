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
            colors: {
                brand: {
                    // Cream & Noir — Luxury Minimal Palette
                    bg:        '#FAF9F7',   // warm off-white canvas
                    surface:   '#F3F0EB',   // subtle warm card background
                    border:    '#E5E1DA',   // warm, soft divider
                    dark:      '#1A1916',   // warm near-black for headings & body
                    muted:     '#8A877F',   // warm mid-tone for secondary text
                    primary:   '#1A1916',   // primary action color (dark)
                    gold:      '#B8936A',   // warm amber gold — accent & highlights
                    'gold-lt': '#D4B896',   // lighter gold for hover states
                    cream:     '#EDE8DF',   // creamy beige for tags/chips
                    success:   '#4A7259',   // muted sage green
                }
            },
            fontFamily: {
                sans:    ['Plus Jakarta Sans', ...defaultTheme.fontFamily.sans],
                display: ['Cormorant Garamond', 'Georgia', ...defaultTheme.fontFamily.serif],
            },
            fontSize: {
                '10xl': ['10rem',  { lineHeight: '0.9', letterSpacing: '-0.04em' }],
                '9xl':  ['8rem',   { lineHeight: '0.9', letterSpacing: '-0.04em' }],
                '8xl':  ['6rem',   { lineHeight: '0.9', letterSpacing: '-0.03em' }],
            },
            letterSpacing: {
                tightest: '-0.04em',
                tighter:  '-0.03em',
                wider:     '0.15em',
                widest:    '0.25em',
                ultra:     '0.35em',
            },
            borderRadius: {
                '4xl': '2rem',
                '5xl': '2.5rem',
            },
            animation: {
                'fade-up':     'fadeUp 0.7s cubic-bezier(0.16, 1, 0.3, 1) forwards',
                'fade-in':     'fadeIn 0.5s ease forwards',
                'slide-right': 'slideRight 0.6s cubic-bezier(0.16, 1, 0.3, 1) forwards',
            },
            keyframes: {
                fadeUp: {
                    '0%':   { opacity: '0', transform: 'translateY(24px)' },
                    '100%': { opacity: '1', transform: 'translateY(0)' },
                },
                fadeIn: {
                    '0%':   { opacity: '0' },
                    '100%': { opacity: '1' },
                },
                slideRight: {
                    '0%':   { opacity: '0', transform: 'translateX(-20px)' },
                    '100%': { opacity: '1', transform: 'translateX(0)' },
                },
            },
            transitionTimingFunction: {
                'luxury': 'cubic-bezier(0.16, 1, 0.3, 1)',
            },
            boxShadow: {
                'luxury':   '0 2px 40px 0 rgba(26, 25, 22, 0.06)',
                'card':     '0 1px 3px 0 rgba(26, 25, 22, 0.08)',
                'elevated': '0 8px 48px 0 rgba(26, 25, 22, 0.12)',
            },
        },
    },

    plugins: [forms],
};
