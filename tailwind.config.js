import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
        './resources/js/**/*.js',
    ],

    theme: {
        extend: {
            fontFamily: {
                sans: ['Figtree', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                koopik: {
                    50: '#f8f4fc',
                    100: '#efe6f8',
                    200: '#dfcdf1',
                    300: '#c6a5e6',
                    400: '#a874d6',
                    500: '#8b4cc0',
                    600: '#7338a3',
                    700: '#5B2A86',
                    800: '#4a226d',
                    900: '#3d1d58',
                    950: '#260f3b',
                },
            },
            keyframes: {
                float: {
                    '0%, 100%': { transform: 'translateY(0)' },
                    '50%': { transform: 'translateY(-12px)' },
                },
                'gradient-shift': {
                    '0%, 100%': { backgroundPosition: '0% 50%' },
                    '50%': { backgroundPosition: '100% 50%' },
                },
            },
            animation: {
                float: 'float 6s ease-in-out infinite',
                'gradient-shift': 'gradient-shift 8s ease infinite',
            },
        },
    },

    plugins: [forms],
};
