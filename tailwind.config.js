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
                arabic: ['Cairo', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                primary: {
                    50: '#eefbf6',
                    100: '#d6f5e8',
                    200: '#afe9d3',
                    300: '#7bd8b8',
                    400: '#45bf98',
                    500: '#22a57e',
                    600: '#158567',
                    700: '#126a55',
                    800: '#125445',
                    900: '#11463a',
                    950: '#062820',
                },
            },
        },
    },

    plugins: [forms],
};
