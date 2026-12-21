/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './resources/js/app.js',
        './resources/views/**/*.blade.php',
    ],
    plugins: [
        require('@tailwindcss/forms'),
    ],
};
