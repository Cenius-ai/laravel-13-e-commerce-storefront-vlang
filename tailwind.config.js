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
                sans: ['"IBM Plex Sans"', ...defaultTheme.fontFamily.sans],
                mono: ['"IBM Plex Mono"', ...defaultTheme.fontFamily.mono],
            },
            colors: {
                accent: {
                    DEFAULT: '#a654b0',
                    50: '#faf5fb',
                    100: '#f3e8f5',
                    200: '#e8d1ed',
                    300: '#d6b0df',
                    400: '#bf84cc',
                    500: '#a654b0',
                    600: '#8e4196',
                    700: '#75337b',
                    800: '#632c68',
                    900: '#522856',
                },
                surface: {
                    DEFAULT: '#0a0a0a',
                    50: '#f5f5f5',
                    100: '#e5e5e5',
                    200: '#d4d4d4',
                    300: '#a3a3a3',
                    400: '#737373',
                    500: '#525252',
                    600: '#404040',
                    700: '#262626',
                    800: '#171717',
                    900: '#0a0a0a',
                    950: '#050505',
                },
            },
            borderRadius: {
                none: '0px',
                DEFAULT: '0px',
            },
            borderWidth: {
                DEFAULT: '2px',
                '3': '3px',
            },
        },
    },

    plugins: [forms],
};
