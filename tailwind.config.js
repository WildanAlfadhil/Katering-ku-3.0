import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
        './resources/js/**/*.vue',
    ],

    darkMode: 'class',

    theme: {
        extend: {
            colors: {
                "on-secondary-fixed-variant": "#574500",
                "surface-container": "#241f15",
                "secondary-fixed-dim": "#eac33e",
                "surface-container-low": "#201b11",
                "surface-container-lowest": "#120e06",
                "on-primary-fixed-variant": "#5c4300",
                "on-secondary-container": "#3a2d00",
                "on-error-container": "#ffdad6",
                "tertiary": "#b6edff",
                "error": "#ffb4ab",
                "inverse-on-surface": "#363025",
                "on-tertiary-fixed": "#001f27",
                "error-container": "#93000a",
                "on-tertiary": "#003641",
                "primary-fixed-dim": "#f9bd22",
                "background": "#0D211C",
                "surface-container-high": "#2f291f",
                "surface": "#162C26",
                "tertiary-container": "#34daff",
                "text-accent": "#FDE68A",
                "tertiary-fixed": "#afecff",
                "on-error": "#690005",
                "surface-tint": "#f9bd22",
                "inverse-primary": "#795900",
                "primary-fixed": "#ffdf9f",
                "outline": "#9c8f79",
                "secondary-fixed": "#ffe086",
                "on-tertiary-container": "#005c6e",
                "outline-variant": "#4f4633",
                "on-primary": "#402d00",
                "secondary": "#eac33e",
                "on-surface": "#ece1d1",
                "surface-dim": "#17130a",
                "border-subtle": "#2A403A",
                "secondary-container": "#b59200",
                "primary-container": "#fbbf24",
                "text-secondary": "#9CA3AF",
                "on-tertiary-fixed-variant": "#004e5d",
                "on-secondary-fixed": "#231b00",
                "primary": "#ffe1a7",
                "surface-container-highest": "#3a3429",
                "surface-bright": "#3f382d",
                "on-primary-fixed": "#261a00",
                "text-primary": "#F3F4F6",
                "on-secondary": "#3c2f00",
                "on-surface-variant": "#d3c5ac",
                "surface-variant": "#3a3429",
                "inverse-surface": "#ece1d1",
                "on-primary-container": "#6c4f00",
                "on-background": "#ece1d1",
                "tertiary-fixed-dim": "#30d8fd"
            },
            borderRadius: {
                "DEFAULT": "0.25rem",
                "lg": "0.5rem",
                "xl": "0.75rem",
                "full": "9999px"
            },
            spacing: {
                "md": "16px",
                "lg": "24px",
                "xl": "32px",
                "sm": "8px",
                "2xl": "48px",
                "xs": "4px",
                "3xl": "64px"
            },
            fontFamily: {
                sans: ['Outfit', ...defaultTheme.fontFamily.sans],
                serif: ['Playfair Display', ...defaultTheme.fontFamily.serif],
                "headline-md": ["Playfair Display"],
                "h2": ["\"Playfair Display\", serif"],
                "headline-lg-mobile": ["Playfair Display"],
                "headline-lg": ["Playfair Display"],
                "label-sm": ["\"Outfit\", sans-serif"],
                "body-md": ["\"Outfit\", sans-serif"],
                "h1": ["\"Playfair Display\", serif"],
                "headline-xl-mobile": ["Playfair Display"],
                "h3": ["\"Playfair Display\", serif"],
                "headline-xl": ["Playfair Display"]
            },
            fontSize: {
                "headline-md": ["24px", { "lineHeight": "1.3", "fontWeight": "600" }],
                "h2": ["2.5rem", { "lineHeight": "1.2", "fontWeight": "600" }],
                "headline-lg-mobile": ["32px", { "lineHeight": "1.2", "fontWeight": "600" }],
                "headline-lg": ["40px", { "lineHeight": "1.2", "fontWeight": "600" }],
                "label-sm": ["0.875rem", { "lineHeight": "1.4", "fontWeight": "500" }],
                "body-md": ["1rem", { "lineHeight": "1.6", "fontWeight": "400" }],
                "h1": ["3.5rem", { "lineHeight": "1.1", "fontWeight": "700" }],
                "headline-xl-mobile": ["40px", { "lineHeight": "1.1", "fontWeight": "700" }],
                "h3": ["1.5rem", { "lineHeight": "1.3", "fontWeight": "600" }],
                "headline-xl": ["56px", { "lineHeight": "1.1", "fontWeight": "700" }]
            }
        },
    },

    plugins: [forms],
};
