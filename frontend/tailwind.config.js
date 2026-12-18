/** @type {import('tailwindcss').Config} */
module.exports = {
  darkMode: 'class',
  content: ['./app/**/*.{js,jsx,ts,tsx}', './src/**/*.{js,jsx,ts,tsx}'],
  presets: [require('nativewind/preset')],
  theme: {
    extend: {
      fontFamily: {
        sans: ['Roboto', 'sans-serif'],
      },
      colors: {
        brand: '#2B8CFF',
        'brand-dark': '#1A73E8',
        'brand-light': '#E8F3FF',
        cover: '#4DA3FF',
        'cover-circle': '#77B9FF',
        navy: '#14233C',
        'slate-sub': '#64748B',
        muted: '#94A3B8',
        'pastel-yellow': '#FFF4D6',
        'warm-yellow': '#FFB84D',
        'pastel-green': '#E4F7EC',
        'pastel-blue': '#E6F4FF',
        'pastel-pink': '#FFE9EE',
        heart: '#FF5C7A',
        surface: '#F8FAFC',
        'surface-muted': '#F1F5F9',
      },
    },
  },
  plugins: [],
};
