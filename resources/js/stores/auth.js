import { defineStore } from 'pinia';
import { ref, computed } from 'vue';
import axios from 'axios';

export const useAuthStore = defineStore('auth', () => {
    const user = ref(null);
    const loading = ref(false);

    const isAuthenticated = computed(() => !!user.value);
    const role = computed(() => user.value?.role ?? null);
    const isAdmin = computed(() => role.value === 'admin');

    async function fetchUser() {
        try {
            const { data } = await axios.get('/api/me');
            user.value = data.user;
        } catch {
            user.value = null;
        }
    }

    async function login(credentials) {
        // Sanctum SPA auth requires fetching the CSRF cookie first
        await axios.get('/sanctum/csrf-cookie');

        const { data } = await axios.post('/api/login', credentials);
        user.value = data.user;
    }

    async function logout() {
        await axios.post('/api/logout');
        user.value = null;
    }

    return {
        user,
        loading,
        isAuthenticated,
        role,
        isAdmin,
        fetchUser,
        login,
        logout,
    };
});
