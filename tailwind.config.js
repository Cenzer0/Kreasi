import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    darkMode: 'class',
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
    ],

    theme: {
        extend: {
            fontFamily: {
                sans: ['Inter', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                kreasi: {
                    50: '#fff4ed',
                    100: '#ffe6d3',
                    200: '#ffca9e',
                    300: '#ffa75f',
                    400: '#ff7b28',
                    500: '#fe5a00', // Logo Orange Primary
                    600: '#ed4800',
                    700: '#c53400',
                    800: '#9c2a08',
                    900: '#7d240b',
                },
            }
        },
    },

    plugins: [forms],
};
