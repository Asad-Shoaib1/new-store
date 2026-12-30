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
                display: ['"Playfair Display"', 'Georgia', 'serif'],
            },
            colors: {
                brand: {
                    50: '#faf8f6',
                    100: '#f3ede4',
                    200: '#e6d8c7',
                    300: '#d4bb9d',
                    400: '#bf9a70',
                    500: '#ab7f50',
                    600: '#916942',
                    700: '#755538',
                    800: '#5f4630',
                    900: '#4f3b2a',
                    950: '#2a1e16',
                },
            },
        },
    },

    plugins: [forms],
};
