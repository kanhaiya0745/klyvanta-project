import { defineConfig } from "vite";
import laravel from "laravel-vite-plugin";
import tailwindcss from "@tailwindcss/vite";

export default defineConfig({
    // Keep CSS-referenced assets relative so fonts also load when the app is
    // served from a subdirectory (for example, WAMP's /project/public path).
    base: "./",
    plugins: [
        laravel({
            input: ["resources/css/app.css", "resources/js/app.js"],
            refresh: true,
        }),
        tailwindcss(),
    ],
    server: {
        watch: {
            ignored: ["**/storage/framework/views/**"],
        },
    },
    build: {
        outDir: "dist",
        emptyOutDir: true,
    },
});
