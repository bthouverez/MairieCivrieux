// Merge this into the Laravel app's tailwind.config.js (the one Vite builds).
// Content paths assume the default Laravel layout; adjust to your app's structure.
module.exports = {
  darkMode: 'class',
  content: [
    './resources/views/**/*.blade.php',
    './vendor/filament/**/*.blade.php', // keep if you also theme Filament panels
  ],
  theme: {
    extend: {
      colors: {
        brand: { DEFAULT: '#174A72', light: '#287DA5' },
        teal: '#70B8C5',
        leaf: '#52765D',
        ink: '#263746',
        muted: '#657887',
        mist: '#F3F6F8',
      },
    },
  },
  plugins: [],
};
