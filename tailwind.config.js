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
        // Palette principale - Violet, Noir, Blanc
        purple: {
          50: '#f5f3ff',
          100: '#ede9fe',
          200: '#ddd6fe',
          300: '#c4b5fd',
          400: '#a78bfa',
          500: '#8b5cf6', // Violet principal
          600: '#7c3aed', // Violet foncé (primary)
          700: '#6d28d9',
          800: '#5b21b6',
          900: '#4c1d95',
          950: '#2e1065',
        },
        gray: {
          50: '#f9fafb',
          100: '#f3f4f6',
          200: '#e5e7eb',
          300: '#d1d5db',
          400: '#9ca3af',
          500: '#6b7280',
          600: '#4b5563',
          700: '#374151',
          800: '#1f2937',
          900: '#111827', // Noir principal
          950: '#030712', // Noir profond
        },
        white: {
          DEFAULT: '#ffffff',
          50: '#fafafa',
          100: '#f5f5f5',
        },
        // Couleurs d'accent pour le salon
        accent: {
          lavender: '#e0e7ff',
          amethyst: '#c084fc',
          orchid: '#d8b4fe',
        }
      },
      fontFamily: {
        sans: ['Inter', 'ui-sans-serif', 'system-ui', 'sans-serif'],
        elegant: ['Playfair Display', 'serif'],
      },
      backgroundImage: {
        'gradient-purple': 'linear-gradient(135deg, #8b5cf6 0%, #7c3aed 100%)',
        'gradient-subtle': 'linear-gradient(135deg, #f5f3ff 0%, #ede9fe 100%)',
      },
      boxShadow: {
        'purple': '0 4px 14px 0 rgba(139, 92, 246, 0.15)',
        'purple-lg': '0 10px 25px -5px rgba(139, 92, 246, 0.25)',
      }
    },
  },
  plugins: [],
}
