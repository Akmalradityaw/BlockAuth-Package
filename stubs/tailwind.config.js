import { createRequire } from 'node:module';

const require = createRequire(import.meta.url);
const preset = require('./tailwind.preset.cjs');

/** @type {import('tailwindcss').Config} */
export default {
    presets: [preset],
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
        './resources/js/**/*.jsx',
        './resources/js/**/*.js',
    ],
    plugins: [require('daisyui')],
};
