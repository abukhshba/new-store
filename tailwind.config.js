import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';
import typography from '@tailwindcss/typography';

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
                cyber: {
                    black: '#030014',
                    dark: '#050505',
                    blue: '#00f6ff',
                    purple: '#7000ff',
                    pink: '#ff00ff',
                },
                glass: {
                    DEFAULT: 'rgba(255, 255, 255, 0.03)',
                    border: 'rgba(255, 255, 255, 0.1)',
                }
            },
            fontFamily: {
                sans: ['Inter', ...defaultTheme.fontFamily.sans],
                display: ['Space Grotesk', ...defaultTheme.fontFamily.sans],
            },
            animation: {
                'glow': 'glow 3s ease-in-out infinite alternate',
                'float': 'float 6s ease-in-out infinite',
                'pulse-slow': 'pulse 4s cubic-bezier(0.4, 0, 0.6, 1) infinite',
            },
            keyframes: {
                glow: {
                    '0%': { boxShadow: '0 0 5px rgba(112, 0, 255, 0.2)' },
                    '100%': { boxShadow: '0 0 20px rgba(112, 0, 255, 0.6)' },
                },
                float: {
                    '0%, 100%': { transform: 'translateY(0)' },
                    '50%': { transform: 'translateY(-10px)' },
                }
            },
            backgroundImage: {
                'mesh-gradient': 'radial-gradient(at 50% 50%, rgba(112, 0, 255, 0.15) 0%, transparent 50%), radial-gradient(at 0% 0%, rgba(0, 246, 255, 0.1) 0%, transparent 40%)',
            }
        },
    },

    plugins: [forms, typography],
};
