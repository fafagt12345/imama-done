import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';
import typography from '@tailwindcss/typography';

/** @type {import('tailwindcss').Config} */
export default {
    darkMode: 'class', // Enable dark mode based on 'class'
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
                // Tambahkan font kustom jika diperlukan, e.g., 'Poppins', 'Montserrat'
            },
            colors: {
                'emerald-green': '#047857', // Contoh Emerald Green
                'dark-gray': '#1a202c',     // Contoh Dark Gray
                // Tambahkan gradien kustom jika diperlukan
            },
        },
    },

    plugins: [forms, typography],
};