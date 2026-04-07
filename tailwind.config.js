import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
        './resources/js/**/*.vue',
    ],

    theme: {
        extend: {
            fontFamily: {
                sans: ['Figtree', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                main: "var(--main-color)",
                "main-light": "var(--main-light-color)",
                "main-org": "var(--main-color-org)",
                "text": "var(--text-color)",
                "text-dark": "var(--text-dark-color)",
                "text-light": "var(--text-light-color)",
                "border": "var(--border-color)",
                "gray-background": "var(--gray-background-color)",

                dark: "var(--dark-color)",

            }
        },
    },

    plugins: [forms],
};
