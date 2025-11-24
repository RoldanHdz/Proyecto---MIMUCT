import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/css/app.css',
                'resources/js/app.js',

                'resources/css/admin/admin-forms.css',
                'resources/js/admin/form-scripts.js',
                'resources/css/admin/admin-components.css',
                'resources/js/admin/visibility-toggle.js',
                'resources/js/admin/pages/eventos-form.js',
                'resources/js/admin/multi-file-upload.js',
                'resources/js/admin/pages/piezas-index.js',
                'resources/css/admin/registros.css',
                'resources/js/admin/pages/registros-index.js',
                'resources/css/admin/registros-form.css',
                'resources/js/admin/pages/registros-form.js',
                'resources/js/admin/pages/sala-form.js',
                'resources/css/admin/reportes.css',
                'resources/js/admin/pages/reportes-index.js',

                'resources/css/public/components/gallery-modal.css',
                'resources/js/public/components/gallery-modal.js',
                'resources/css/public/components/sala-show-base.css',
                'resources/js/public/components/background-slidershow.js',
                'resources/js/public/components/navigation.js',
                'resources/js/public/components/footer.js',

                'resources/js/public/pages/home.js',
                'resources/js/public/pages/atracciones.js',
                'resources/js/public/pages/eventos.js',
                'resources/js/public/pages/salas.js',
                'resources/js/public/pages/sala-show.js',
                'resources/css/public/escaner.css',
                'resources/css/public/atracciones.css',
                'resources/js/public/pages/escaner.js',
            ],
            refresh: true,
        }),
    ],
});
