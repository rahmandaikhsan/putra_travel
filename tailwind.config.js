// tailwind.config.js
/** @type {import('tailwindcss').Config} */
module.exports = {
    content: [
      // Tambahkan path ke semua file yang berisi kelas Tailwind Anda
      // Contoh untuk Laravel Blade dan file JavaScript/Vue/React:
      './resources/**/*.blade.php',
      './resources/**/*.js',
      './resources/**/*.vue',
    ],
    theme: {
      extend: {},
    },
    plugins: [],
  }