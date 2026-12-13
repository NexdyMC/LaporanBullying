/** @type {import('tailwindcss').Config} */
export default {
  darkMode: 'class',
  content: [
    './resources/views/**/*.blade.php',
    './resources/js/**/*.js',
  ],
  theme: {
    extend: {
      fontFamily: {
        heading: ['Poppins', 'sans-serif'],
        sans: ['Inter', 'sans-serif'],
      },
      colors: {
        bg: 'rgb(var(--bg) / <alpha-value>)',
        surface: 'rgb(var(--surface) / <alpha-value>)',
        line: 'rgb(var(--line) / <alpha-value>)',
        soft: 'rgb(var(--soft) / <alpha-value>)',
        text: 'rgb(var(--text) / <alpha-value>)',
        muted: 'rgb(var(--muted) / <alpha-value>)',
        primary: 'rgb(var(--primary) / <alpha-value>)',
        on: 'rgb(var(--on) / <alpha-value>)',
        'f-bg': 'rgb(var(--f-bg) / <alpha-value>)',
        'f-text': 'rgb(var(--f-text) / <alpha-value>)',
        'f-muted': 'rgb(var(--f-muted) / <alpha-value>)',
        'f-line': 'rgb(var(--f-line) / <alpha-value>)',
        'f-accent': 'rgb(var(--f-accent) / <alpha-value>)',
        'f-on': 'rgb(var(--f-on) / <alpha-value>)',
        'h-bg': 'rgb(var(--h-bg) / <alpha-value>)',
      },
    },
  },
  plugins: [],
};
