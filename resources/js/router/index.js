import { createRouter, createWebHistory } from 'vue-router';
import { useAuthStore } from '../stores/auth';
import AppLayout from '../layouts/AppLayout.vue';

const routes = [
    {
        path: '/login',
        name: 'login',
        component: () => import('../pages/Login.vue'),
        meta: { guest: true },
    },
    {
        path: '/unauthorized',
        name: 'unauthorized',
        component: () => import('../pages/Unauthorized.vue'),
        meta: { requiresAuth: true },
    },
    {
        path: '/',
        component: AppLayout,
        meta: { requiresAuth: true },
        children: [
            {
                path: '',
                name: 'dashboard',
                component: () => import('../pages/Dashboard.vue'),
            },
            {
                path: 'inventory',
                name: 'inventory',
                component: () => import('../pages/Inventory.vue'),
            },
            {
                path: 'admin/users',
                name: 'admin.users',
                component: () => import('../pages/admin/Users.vue'),
                meta: { requiresRole: 'admin' },
            },
            {
                path: 'admin/imports',
                name: 'admin.imports',
                component: () => import('../pages/admin/ImportLogs.vue'),
                meta: { requiresRole: 'admin' },
            },
        ],
    },
];

const router = createRouter({
    history: createWebHistory(),
    routes,
});

// Track whether we've attempted to load the user session on first page load
let authLoaded = false;

router.beforeEach(async (to) => {
    const auth = useAuthStore();

    // On first navigation, try to restore the session from the cookie
    if (!authLoaded) {
        authLoaded = true;
        auth.loading = true;
        await auth.fetchUser();
        auth.loading = false;
    }

    // Guest-only routes (login): redirect authenticated users to dashboard
    if (to.meta.guest && auth.isAuthenticated) {
        return { name: 'dashboard' };
    }

    // Protected routes: redirect unauthenticated users to login
    if (to.meta.requiresAuth && !auth.isAuthenticated) {
        return { name: 'login' };
    }

    // Role-based routes: check if user has the required role
    const requiredRole = to.meta.requiresRole || to.matched.find(r => r.meta.requiresRole)?.meta.requiresRole;
    if (requiredRole && auth.role !== requiredRole) {
        return { name: 'unauthorized' };
    }
});

export default router;
