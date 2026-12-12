import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/css/app.css',
                'resources/js/app.js',
                'resources/css/pages/jobs-listing.css',
                'resources/js/pages/jobs-listing.js',
                'resources/js/pages/profile-wizard.js',
                'resources/css/employer/main.css',
                'resources/js/employer/main.js',
                'resources/js/employer/job-form.js',
                'resources/css/employer/registration.css',
                'resources/js/employer/registration.js',
                'resources/js/employer/applications.js',
            ],
            refresh: true,
        }),
    ],
});
