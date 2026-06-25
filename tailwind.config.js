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
                body: ['Inter', ...defaultTheme.fontFamily.sans],
                headline: ['Manrope', ...defaultTheme.fontFamily.sans],
                display: ['Manrope', ...defaultTheme.fontFamily.sans],
                label: ['Inter', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                primary: '#001d44',
                'on-primary': '#ffffff',
                'primary-container': '#00326b',
                'on-primary-container': '#6b9bef',
                'primary-fixed': '#d7e2ff',
                'primary-fixed-dim': '#abc7ff',
                'on-primary-fixed': '#001b3f',
                'on-primary-fixed-variant': '#00458f',

                secondary: '#4d6073',
                'on-secondary': '#ffffff',
                'secondary-container': '#cee2f8',
                'secondary-fixed': '#d1e5fb',
                'secondary-fixed-dim': '#b5c9df',
                'on-secondary-container': '#516578',
                'on-secondary-fixed': '#081d2d',
                'on-secondary-fixed-variant': '#36495b',

                tertiary: '#002323',
                'on-tertiary': '#ffffff',
                'tertiary-container': '#003a3a',
                'tertiary-fixed': '#93f2f2',
                'tertiary-fixed-dim': '#76d6d5',
                'on-tertiary-fixed': '#002020',
                'on-tertiary-fixed-variant': '#004f4f',
                'on-tertiary-container': '#47aaaa',

                surface: '#f7f9fb',
                'surface-dim': '#d8dadc',
                'surface-bright': '#f7f9fb',
                'surface-container-lowest': '#ffffff',
                'surface-container-low': '#f2f4f6',
                'surface-container': '#eceef0',
                'surface-container-high': '#e6e8ea',
                'surface-container-highest': '#e0e3e5',
                'surface-variant': '#e0e3e5',
                'on-surface': '#191c1e',
                'on-surface-variant': '#43474f',
                'inverse-surface': '#2d3133',
                'inverse-on-surface': '#eff1f3',
                'inverse-primary': '#abc7ff',

                background: '#f7f9fb',
                'on-background': '#191c1e',

                outline: '#737780',
                'outline-variant': '#c3c6d1',

                error: '#ba1a1a',
                'on-error': '#ffffff',
                'error-container': '#ffdad6',
                'on-error-container': '#93000a',

                'surface-tint': '#255dad',
            },
            borderRadius: {
                DEFAULT: '0.25rem',
                lg: '0.5rem',
                xl: '0.75rem',
                '2xl': '1rem',
                '3xl': '1.5rem',
                full: '9999px',
            },
            backdropBlur: {
                glass: '24px',
            },
        },
    },

    plugins: [forms],
};
