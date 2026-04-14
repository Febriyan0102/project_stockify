import flowbite from 'flowbite/plugin';

export default {
    content: [
        "./resources/**/*.blade.php",
        "./resources/**/*.js",

        // 🔥 WAJIB
        "./node_modules/flowbite/**/*.js",
    ],
    theme: {
        extend: {},
    },
    plugins: [
        flowbite,
    ],
}