/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './resources/views/**/*.blade.php',
        './resources/js/**/*.js',
        './config/site.php',
    ],
    theme: {
        extend: {
            colors: {
                industrial: {
                    bg: '#F4F6F8',
                    surface: '#FFFFFF',
                    charcoal: '#14181C',
                    slate: '#2A333C',
                    muted: '#52606D',
                    zinc: '#C9D1D9',
                },
                steel: {
                    50: '#EDF3F8',
                    100: '#D6E4F0',
                    200: '#B0CBE1',
                    300: '#7DA8CC',
                    400: '#4B82B2',
                    500: '#2E6696',
                    600: '#1F4E79',
                    700: '#183D60',
                    800: '#132F4A',
                    900: '#0E2236',
                    950: '#091522',
                },
                ambercta: {
                    400: '#F7BD2E',
                    500: '#F2A900',
                    600: '#D69400',
                    700: '#B37B00',
                },
            },
            fontFamily: {
                display: ['"Barlow Condensed"', 'ui-sans-serif', 'system-ui', 'sans-serif'],
                sans: ['"Inter"', 'ui-sans-serif', 'system-ui', 'sans-serif'],
            },
            boxShadow: {
                industrial: '0 1px 2px rgba(20, 24, 28, 0.04), 0 8px 24px -12px rgba(20, 24, 28, 0.10)',
                'industrial-hover': '0 4px 10px rgba(20, 24, 28, 0.06), 0 18px 36px -14px rgba(31, 78, 121, 0.18)',
            },
        },
    },
    plugins: [],
};
