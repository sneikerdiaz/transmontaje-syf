import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';
import typography from '@tailwindcss/typography';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
        './resources/js/**/*.js',
    ],

    theme: {
        extend: {
            fontFamily: {
                sans: ['Inter', ...defaultTheme.fontFamily.sans],
                display: ['Oswald', 'Inter', ...defaultTheme.fontFamily.sans],
                ui: ['Inter', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                brand: {
                    navy: '#0B2540',
                    'navy-soft': '#12365A',
                    royal: '#0F2E4C',
                    blue: '#1F5FA8',
                    sky: '#4A8FD4',
                    'sky-soft': '#7FB0DE',

                    green: '#1E4E3C',
                    'green-deep': '#15382B',
                    'green-soft': '#2E6B52',
                    emerald: '#2F7D6B',
                    teal: '#3E8B7D',

                    concrete: '#A8B0B8',
                    'concrete-light': '#CBD3DA',
                    steel: '#4E5A66',
                    smoke: '#8B99A8',
                    slate: '#55677D',

                    paper: '#F3F5F7',
                    porcelain: '#EAEEF2',
                    white: '#FFFFFF',
                    ink: '#0B2540',
                    'ink-soft': '#33475B',
                    stone: '#C9D2DA',
                    'stone-deep': '#7C8A98',
                    cloud: '#E4E9EE',
                    fog: '#F0F3F6',
                    mist: '#F7F9FB',

                    accent: '#C9862D',
                    'accent-soft': '#F3E4C9',
                },
            },
            backgroundImage: {
                'obra-grid': 'linear-gradient(to right, rgb(11 37 64 / 0.06) 1px, transparent 1px), linear-gradient(to bottom, rgb(11 37 64 / 0.06) 1px, transparent 1px)',
                'obra-diagonal': 'repeating-linear-gradient(135deg, rgb(31 95 168 / 0.08) 0 2px, transparent 2px 24px)',
                'obra-radial': 'radial-gradient(circle at 20% 10%, rgb(31 95 168 / 0.20), transparent 42%), radial-gradient(circle at 86% 8%, rgb(30 78 60 / 0.18), transparent 38%)',
                'obra-stripes': 'repeating-linear-gradient(45deg, rgb(201 134 45 / 0.10) 0 10px, transparent 10px 26px)',
            },
            backgroundSize: {
                'grid-md': '34px 34px',
            },
            boxShadow: {
                panel: '0 18px 42px rgb(11 37 64 / 16%)',
                float: '0 14px 32px rgb(31 95 168 / 18%)',
                glow: '0 0 24px rgb(201 134 45 / 24%)',
            },
        },
    },

    plugins: [forms, typography],
};