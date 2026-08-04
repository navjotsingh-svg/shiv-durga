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
                temple: {
                    50: '#fff8f0',
                    100: '#ffedd5',
                    200: '#fed7aa',
                    300: '#fdba74',
                    400: '#fb923c',
                    500: '#f97316',
                    600: '#ea580c',
                    700: '#c2410c',
                    800: '#9a3412',
                    900: '#7c2d12',
                    maroon: '#7f1d1d',
                    cream: '#fffbf5',
                },
            },
            boxShadow: {
                temple: '0 10px 40px -10px rgba(154, 52, 18, 0.15)',
                'temple-sm': '0 4px 20px -4px rgba(154, 52, 18, 0.12)',
            },
        },
    },

    plugins: [forms],
};
