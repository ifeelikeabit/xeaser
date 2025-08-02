import { defineConfig } from "vite";
import laravel from "laravel-vite-plugin";
import vue from "@vitejs/plugin-vue";

export default defineConfig({
    plugins: [
        laravel({
            input: ["resources/css/app.css", "resources/js/app.js"],
            refresh: true,
        }),
        vue(),  // Vue plugin'ini buraya ekleyin
    ],
    build: {
        outDir: "public/build",
    },
    server: {
        proxy: {
            "/app": "http://localhost",
        },
    },
});
