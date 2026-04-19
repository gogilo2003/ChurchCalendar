import forms from '@tailwindcss/forms';
import defaultTheme from 'tailwindcss/defaultTheme';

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
                primary: {
                    50: '#e6f2ea',
                    100: '#cce6d6',
                    200: '#99ccad',
                    300: '#66b384',
                    400: '#33995a',
                    500: '#1F7E3E',
                    600: '#196632',
                    700: '#144f27',
                    800: '#0f381b',
                    900: '#0a210f',
                    950: '#051408',
                },
                secondary: {
                    50: '#e6f4f8',
                    100: '#cce9f1',
                    200: '#99d3e3',
                    300: '#66bdd5',
                    400: '#33a7c7',
                    500: '#2390B7',
                    600: '#1c7393',
                    700: '#15566f',
                    800: '#0e394a',
                    900: '#071c26',
                    950: '#030f13',
                },
                danger: {
                    50: '#fdeaea',
                    100: '#fcd5d5',
                    200: '#f9abab',
                    300: '#f68181',
                    400: '#f35757',
                    500: '#F74038',
                    600: '#c6332d',
                    700: '#952622',
                    800: '#631918',
                    900: '#320c0d',
                    950: '#190606',
                },
                warning: {
                    50: '#fef3e6',
                    100: '#fde7cd',
                    200: '#fccf9b',
                    300: '#fbb769',
                    400: '#fa9f37',
                    500: '#FF9931',
                    600: '#cc7a27',
                    700: '#995c1d',
                    800: '#663d14',
                    900: '#331e0a',
                    950: '#190f05',
                },
            },
        },
    },

    plugins: [forms],
};
