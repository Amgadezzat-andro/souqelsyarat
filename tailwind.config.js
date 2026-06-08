import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
    ],

    theme: {
        extend: {
            fontFamily: {
                sans: ['Figtree', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                brand: {
                    primary: {
                        DEFAULT: '#E26A18', // Provided primary orange
                        50: '#FFF5EC',
                        100: '#FFE9D6',
                        200: '#FFD1AC',
                        300: '#FFB075',
                        400: '#F0893D',
                        500: '#E26A18',
                        600: '#C25412',
                        700: '#9B410E',
                        800: '#73300A',
                        900: '#522207',
                    },
                    dark: {
                        DEFAULT: '#2D3E4F', // Provided dark slate/blue
                        50: '#F2F5F7',
                        100: '#E1E8ED',
                        200: '#C3D1DB',
                        300: '#A0B5C5',
                        400: '#6F8EA4',
                        500: '#4D6F87',
                        600: '#39566C',
                        700: '#2F4659',
                        800: '#2D3E4F',
                        900: '#1E2A36',
                    },
                    white: '#FFFFFF',
                    gradient: {
                        start: '#E26A18',
                        end: '#FFB075'
                    }
                }
            },
            boxShadow: {
                'brand-glow': '0 4px 14px 0 rgba(255,122,0,0.35)'
            },
            backgroundImage: theme => ({
                'brand-radial': 'radial-gradient(circle at 30% 30%, #FFB075, #E26A18 60%)',
                'brand-linear': 'linear-gradient(135deg, #E26A18 0%, #FFB075 100%)'
            })
        },
    },

    plugins: [forms],
};
