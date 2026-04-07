import 'bootstrap/dist/css/bootstrap.min.css';
import 'bootstrap/dist/js/bootstrap.bundle.min.js';
import '../css/app.css';
import '../css/CustomLayout.css';
import '@fortawesome/fontawesome-free/css/all.min.css';
import GlobalSpinner from './GlobalSpinner';
import '../css/global-spinner.css';
import { router } from '@inertiajs/vue3';

import { createInertiaApp } from '@inertiajs/vue3';
import { resolvePageComponent } from 'laravel-vite-plugin/inertia-helpers';
import { createApp, h } from 'vue';
import { createPinia } from 'pinia';

import { ZiggyVue } from '../../vendor/tightenco/ziggy';

// PrimeVue imports
import PrimeVue from 'primevue/config';

import DynamicDialog from 'primevue/dynamicdialog';
import DialogService from 'primevue/dialogservice';
import ConfirmDialog from 'primevue/confirmdialog';
import ConfirmationService from 'primevue/confirmationservice';
import AutoComplete from 'primevue/autocomplete';
import Aura from '@primeuix/themes/aura';
import ToastService from 'primevue/toastservice';
import Drawer from 'primevue/drawer';
import Button from 'primevue/button';
import Avatar from 'primevue/avatar';

import 'bootstrap/dist/css/bootstrap.min.css';
import 'bootstrap/dist/js/bootstrap.bundle.min.js';




const appName = import.meta.env.VITE_APP_NAME || 'Laravel';

createInertiaApp({
    title: (title) => `${title} - ${appName}`,
    resolve: (name) =>
        resolvePageComponent(
            `./Pages/${name}.vue`,
            import.meta.glob('./Pages/**/*.vue'),
        ),
    setup({ el, App, props, plugin }) {
        return createApp({ render: () => h(App, props) })
            .use(plugin)
            .use(createPinia())
            .use(ZiggyVue)
            .use(ToastService)
            .use(PrimeVue, {
                theme: {
                    preset: Aura,
                    options: {
                        prefix: 'p',
                        darkModeSelector: '.light',
                        cssLayer: false
                    }
                }
            })
            .use(ConfirmationService)
            .use(DialogService)
            .component('DynamicDialog', DynamicDialog)
            .component('AutoComplete', AutoComplete)
            .component('Drawer', Drawer)
            .component('Button', Button)
            .component('Avatar', Avatar)
            .component('ConfirmDialog', ConfirmDialog)
            .provide('dialogService', DialogService)
            .mount(el);
    },
    progress: false, // Disable default Inertia progress bar
});

router.on('start', () => GlobalSpinner.start());
router.on('finish', () => GlobalSpinner.stop());
