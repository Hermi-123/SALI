import { createApp } from 'vue';
import router from './router';
import MainLayout from './layouts/MainLayout.vue';
import { i18n } from './i18n';

const app = createApp(MainLayout);
app.use(router);

// Make $t and $i18n available in every component
app.config.globalProperties.$t = (key) => i18n.t(key);
app.config.globalProperties.$i18n = i18n;

app.mount('#app');
