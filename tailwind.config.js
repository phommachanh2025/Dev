import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';
import typography from '@tailwindcss/typography';
import aspectRatio from '@tailwindcss/aspect-ratio';

/** @type {import('tailwindcss').Config} */
export default {
    // 1. Content Detection: ກວດສອບໄຟລ໌ທັງໝົດເພື່ອເຮັດ PurgeCSS ໃຫ້ File size ນ້ອຍທີ່ສຸດ
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
        './resources/js/**/*.js',
        './resources/js/**/*.vue', // ຮອງຮັບຫາກມີການໃຊ້ Vue.js ໃນອະນາຄົດ
    ],

    // 2. Dark Mode: ໃຊ້ 'class' strategy ເພື່ອໃຫ້ User ສາມາດ switch ໂໝດໄດ້ໃນ ERP
    darkMode: 'class',

    theme: {
        extend: {
            // 3. Typography: ເພີ່ມ Font ພາສາລາວ (Phetsarath OT) ເປັນ Standard
            fontFamily: {
                sans: ['Inter', 'Phetsarath OT', ...defaultTheme.fontFamily.sans],
                display: ['Poppins', 'Phetsarath OT', ...defaultTheme.fontFamily.sans],
            },
            // 4. Color Palette: ກຳນົດສີຕາມ Brand Identity (KPG Logo) ແລະ Functional Colors
            colors: {
                primary: {
                    50: '#fff7ed',
                    100: '#ffedd5',
                    200: '#fed7aa',
                    300: '#fdba74',
                    400: '#fb923c',
                    500: '#f97316', // Main Brand Orange
                    600: '#ea580c',
                    700: '#c2410c',
                    800: '#9a3412',
                    900: '#7c2d12',
                },
                dark: {
                    50: '#efefef',
                    100: '#dedfdf',
                    200: '#cececf',
                    300: '#bdbebf',
                    400: '#adaeaf',
                    500: '#9d9e9e',
                    600: '#8c8e8e',
                    700: '#7c7d7e',
                    800: '#6b6d6e',
                    900: '#5b5d5e',
                },
                success: {
                    50: '#f0fdf4',
                    100: '#dcfce7',
                    200: '#bbf7d0',
                    300: '#86efac',
                    400: '#4ade80',
                    500: '#22c55e',
                    600: '#16a34a',
                    700: '#15803d',
                    800: '#166534',
                    900: '#14532d',
                },
                warning: {
                    50: '#fffbeb',
                    100: '#fef3c7',
                    200: '#fde68a',
                    300: '#fcd34d',
                    400: '#fbbf24',
                    500: '#f59e0b',
                    600: '#d97706',
                    700: '#b45309',
                    800: '#92400e',
                    900: '#78350f',
                },
                danger: {
                    50: '#fef2f2',
                    100: '#fee2e2',
                    200: '#fecaca',
                    300: '#fca5a5',
                    400: '#f87171',
                    500: '#ef4444',
                    600: '#dc2626',
                    700: '#b91c1c',
                    800: '#991b1b',
                    900: '#7f1d1d',
                },
            },
            // 5. Custom Spacing & Utilities
            spacing: {
                '128': '32rem',
                '144': '36rem',
            },
            // 6. Animations: ສຳລັບ UI Micro-interactions
            animation: {
                'fade-in': 'fadeIn 0.5s ease-in-out',
                'slide-up': 'slideUp 0.3s ease-out',
                'slide-down': 'slideDown 0.3s ease-out',
            },
            keyframes: {
                fadeIn: {
                    '0%': { opacity: '0' },
                    '100%': { opacity: '1' },
                },
                slideUp: {
                    '0%': { transform: 'translateY(10px)', opacity: '0' },
                    '100%': { transform: 'translateY(0)', opacity: '1' },
                },
                slideDown: {
                    '0%': { transform: 'translateY(-10px)', opacity: '0' },
                    '100%': { transform: 'translateY(0)', opacity: '1' },
                },
            },
        },
    },

    // 7. Plugins: ເພີ່ມ Plugins ທີ່ຈຳເປັນສຳລັບລະບົບຈັດການຂໍ້ມູນ
    plugins: [
        forms,          // ຈັດການ Style ຂອງ Input, Checkbox, Radio
        typography,     // ຈັດການ Style ຂອງ HTML content (ເຊັ່ນ: ຈາກ Text Editor)
        aspectRatio,    // ຈັດການອັດຕາສ່ວນຮູບພາບ ຫຼື ວິດີໂອ
    ],
};