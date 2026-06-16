import { createRouter, createWebHistory } from 'vue-router';
import Home from './pages/Home.vue';
import Products from './pages/Products.vue';
import AboutUs from './pages/AboutUs.vue';
import ContactUs from './pages/ContactUs.vue';
import AdminDashboard from './pages/admin/Dashboard.vue';
import AdminInquiries from './pages/admin/Inquiries.vue';
import AdminLogin from './pages/admin/Login.vue';

const routes = [
  { path: '/', component: Home, name: 'home' },
  { path: '/products', component: Products, name: 'products' },
  { path: '/about-us', component: AboutUs, name: 'about-us' },
  { path: '/contact-us', component: ContactUs, name: 'contact-us' },
  { path: '/admin/dashboard', component: AdminDashboard, name: 'admin.dashboard' },
  { path: '/admin/inquiries', component: AdminInquiries, name: 'admin.inquiries' },
  { path: '/admin/login', component: AdminLogin, name: 'admin.login' },
];

const router = createRouter({
  history: createWebHistory(),
  routes,
  scrollBehavior(to, from, savedPosition) {
    if (savedPosition) {
      return savedPosition;
    } else {
      return { top: 0 };
    }
  }
});

export default router;
