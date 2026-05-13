/** @type {import('tailwindcss').Config} */
module.exports = {
  content: [
    "./*.php",
    "./template-parts/**/*.php",
    "./assets/js/**/*.js"
  ],
  theme: {
    extend: {
      colors: {
        bg:              '#141414',
        surface:         '#1A1A1A',
        card:            '#262626',
        border:          '#333333',
        text:            '#FFFFFF',
        muted:           '#999999',
        subtle:          '#666666',
        primary:         '#703BF7',
        'primary-light': '#A685FA',
        'primary-soft':  '#1F1235',
      },
      fontFamily: {
        sans:    ['Urbanist', 'system-ui', 'sans-serif'],
        display: ['Urbanist', 'sans-serif'],
      }
    },
  },
  plugins: [],
}
