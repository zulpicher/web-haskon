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
                sans: ['Figtree', ...defaultTheme.fontFamily.sans],
            },

            colors: {
                haskon: {
                    background: '#ffffff',
                    surface: '#f8fafd',
                    dark: '#0f172a',

                    primary: '#2563eb',
                    'primary-hover': '#1d4ed8',
                    accent: '#2563eb',
                    'accent-soft': '#eff6ff',

                    text: '#0f172a',
                    muted: '#64748b',
                    inverted: '#ffffff',

                    border: '#e2e8f0',

                    success: '#059669',
                    danger: '#e11d48',
                },
            },
        },
    },

    plugins: [forms],
};
