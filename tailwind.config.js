import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';
import typography from '@tailwindcss/typography';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './vendor/laravel/jetstream/**/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
    ],

    theme: {
        extend: {
            fontFamily: {
                sans: ['Figtree', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                primary: '#E93322',
                "primary-light": '#fcdad9',
                "primary-hover": '#b8271a',
                secondary: '#7BBCC4',
                "secondary-light": '#f0fdff',
                black1: '#141414',
                black2: '#313131',
                whiteTexture: '#F2F2F2',
                error: '#FF0000',
                success: '#01BF4A',
                background: '#F9FAFB',
            },
        },
    },

    plugins: [forms, typography],
};
