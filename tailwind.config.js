// Ubah warna tema di sini (format HEX, otomatis dikonversi ke CSS variable RGB)
const themes = {
  light: {
    bg: '#f4faf8', surface: '#ffffff', line: '#d3e5e0', soft: '#e0f2ef',
    text: '#0b1f1c', muted: '#4a6b64', primary: '#0f766e', on: '#ffffff',
    'f-bg': '#0b1615', 'f-text': '#e6f3f0', 'f-muted': '#92b2ab', 'f-line': '#25413c',
    'f-accent': '#2dd4bf', 'f-on': '#042f2a', 'h-bg': '#0b1615',
    bad: '#b91c1c', 'on-bad': '#ffffff', ok: '#15803d', warn: '#b45309', info: '#0e7490',
    g1: '#dcfce7', g2: '#86efac', g3: '#67e8f9', glow: '255 255 255 / .55',
    s1: '#fef2f2', s2: '#f4faf8',
  },
  dark: {
    bg: '#0b1615', surface: '#12221f', line: '#25413c', soft: '#17342f',
    text: '#e6f3f0', muted: '#92b2ab', primary: '#2dd4bf', on: '#042f2a',
    'f-bg': '#000000', 'f-text': '#e6f3f0', 'f-muted': '#92b2ab', 'f-line': '#25413c',
    'f-accent': '#2dd4bf', 'f-on': '#042f2a', 'h-bg': '#12221f',
    bad: '#f87171', 'on-bad': '#450a0a', ok: '#4ade80', warn: '#fbbf24', info: '#22d3ee',
    g1: '#052e16', g2: '#166534', g3: '#0e7490', glow: '255 255 255 / .10',
    s1: '#1c0a0a', s2: '#0b1615',
  },
};

const toRgb = (v) =>
  v.startsWith('#')
    ? v.slice(1).match(/.{2}/g).map((h) => parseInt(h, 16)).join(' ')
    : v;

const toVars = (theme) =>
  Object.fromEntries(Object.entries(theme).map(([k, v]) => [`--${k}`, toRgb(v)]));

const colors = Object.fromEntries(
  Object.keys(themes.dark).map((k) => [k, `rgb(var(--${k}) / <alpha-value>)`])
);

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
      colors,
    },
  },
  plugins: [
    ({ addBase }) => {
      addBase({
        ':root, .dark': toVars(themes.dark),
        'html:not(.dark)': toVars(themes.light),
      });
    },
  ],
};
