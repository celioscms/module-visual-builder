import '../css/visual-builder.css';

import axios from 'axios';
import { createInertiaApp } from '@inertiajs/vue3';
import { createApp, h } from 'vue';
import VisualBuilderIndex from './Pages/VisualBuilder/Index.vue';

axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';
const csrfMeta = document.querySelector('meta[name="csrf-token"]');
if (csrfMeta) {
    axios.defaults.headers.common['X-CSRF-TOKEN'] = csrfMeta.getAttribute('content');
}

const pages = {
    'VisualBuilder/Index': VisualBuilderIndex,
};

const appElement = document.getElementById('app');

if (appElement) {
    createInertiaApp({
        title: (title) => title || 'Visual Designer',
        resolve: (name) => {
            const page = pages[name];
            if (!page) {
                throw new Error(`Visual Builder page [${name}] not found in standalone bundle.`);
            }
            return page;
        },
        setup({ el, App, props, plugin }) {
            return createApp({ render: () => h(App, props) })
                .use(plugin)
                .mount(el);
        },
        progress: {
            color: '#2a5fa8',
        },
    });
}
