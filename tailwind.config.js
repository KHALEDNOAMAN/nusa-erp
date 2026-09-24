import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
        './resources/js/**/*.js',
    ],

    darkMode: 'class',

    theme: {
        extend: {
            fontFamily: {
                sans: ['Inter', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                primary: {
                    DEFAULT: '#2563EB',
                    50:  '#EFF6FF',
                    100: '#DBEAFE',
                    200: '#BFDBFE',
                    300: '#93C5FD',
                    400: '#60A5FA',
                    500: '#3B82F6',
                    600: '#2563EB',
                    700: '#1D4ED8',
                    800: '#1E40AF',
                    900: '#1E3A8A',
                },
                secondary: {
                    DEFAULT: '#0F172A',
                    800: '#1E293B',
                    700: '#334155',
                    600: '#475569',
                },
                accent: {
                    DEFAULT: '#22C55E',
                    dark: '#16A34A',
                    light: '#4ADE80',
                },
                nusa: {
                    background: '#F8FAFC',
                    surface:    '#FFFFFF',
                    border:     '#E2E8F0',
                    text:       '#1E293B',
                    muted:      '#64748B',
                    subtle:     '#94A3B8',
                    sidebar:    '#0F172A',
                },
            },
            spacing: {
                'sidebar': '260px',
                'topbar': '64px',
            },
            borderRadius: {
                'xl': '12px',
                '2xl': '16px',
                '3xl': '20px',
            },
            boxShadow: {
                'card': '0 1px 3px rgba(0,0,0,0.06), 0 1px 2px rgba(0,0,0,0.04)',
                'card-hover': '0 8px 15px -3px rgba(0,0,0,0.08), 0 4px 6px -2px rgba(0,0,0,0.05)',
                'sidebar-item': '0 2px 8px rgba(37,99,235,0.4)',
                'btn-primary': '0 1px 3px rgba(37, 99, 235, 0.3)',
                'btn-primary-hover': '0 4px 12px rgba(37, 99, 235, 0.4)',
                'glow': '0 0 0 3px rgba(37, 99, 235, 0.15)',
            },
            animation: {
                'fade-in': 'fadeIn 0.2s ease-in-out',
                'slide-in-left': 'slideInLeft 0.3s ease-out',
                'slide-in-up': 'slideInUp 0.2s ease-out',
                'bounce-gentle': 'bounceGentle 1s infinite',
            },
            keyframes: {
                fadeIn: {
                    '0%': { opacity: '0' },
                    '100%': { opacity: '1' },
                },
                slideInLeft: {
                    '0%': { transform: 'translateX(-100%)' },
                    '100%': { transform: 'translateX(0)' },
                },
                slideInUp: {
                    '0%': { transform: 'translateY(8px)', opacity: '0' },
                    '100%': { transform: 'translateY(0)', opacity: '1' },
                },
                bounceGentle: {
                    '0%, 100%': { transform: 'translateY(0)' },
                    '50%': { transform: 'translateY(-4px)' },
                },
            },
            transitionTimingFunction: {
                'smooth': 'cubic-bezier(0.4, 0, 0.2, 1)',
            },
        },
    },

    plugins: [forms],
};
