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
                sans: ['Inter', ...defaultTheme.fontFamily.sans],
                serif: ['Fraunces', ...defaultTheme.fontFamily.serif],
                mono: ['IBM Plex Mono', ...defaultTheme.fontFamily.mono],
            },
            colors: {
                ink: {
                    navy: '#062B66',
                    DEFAULT: '#171E2E',
                },
                muted: '#6C7690',
                faint: '#98A1B8',
                institute: {
                    blue: '#0347B2',
                },
                blue: {
                    soft: '#E7EFFD',
                },
                cendekia: {
                    gold: '#D9720A',
                },
                gold: {
                    bright: '#F1850D',
                    pale: '#FDE6CE',
                },
                parchment: '#F5F7FC',
                paper: '#FFFFFF',
                slate: {
                    DEFAULT: '#54617A',
                    light: '#8B94AC',
                },
                line: '#DFE5F2',
                emerald: {
                    DEFAULT: '#1E8A63',
                    pale: '#E3F3EA',
                },
                terracotta: {
                    DEFAULT: '#C23B2E',
                    pale: '#FBEAE7',
                },
                green: {
                    DEFAULT: '#0F9D58',
                    bg: '#E4F7EC',
                },
                red: {
                    DEFAULT: '#DC3545',
                    bg: '#FDECEE',
                },
                amber: {
                    DEFAULT: '#D98A0E',
                    bg: '#FBF1DF',
                },
            },
        },
    },

    plugins: [forms],
};