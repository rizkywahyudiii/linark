/** @type {import('tailwindcss').Config} */
export default {
  content: [
    "./resources/**/*.blade.php",
    "./resources/**/*.js",
    "./resources/**/*.vue",
  ],
  theme: {
    extend: {
      colors: {
        // Custom colors untuk dashboard
        'sentiment': {
          'positive': '#10B981',
          'negative': '#EF4444',
          'neutral': '#6B7280',
        },
        'dashboard': {
          'primary': '#3B82F6',
          'secondary': '#8B5CF6',
          'accent': '#F59E0B',
        }
      },
      fontFamily: {
        'sans': ['Inter', 'system-ui', 'sans-serif'],
      },
      animation: {
        'pulse-slow': 'pulse 3s cubic-bezier(0.4, 0, 0.6, 1) infinite',
        'bounce-slow': 'bounce 2s infinite',
      },
      boxShadow: {
        'dashboard': '0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06)',
      }
    },
  },
  plugins: [
    // Plugin untuk animasi dan transisi
    require('@tailwindcss/forms'),
  ],
}
