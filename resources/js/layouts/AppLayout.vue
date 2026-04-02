<template>
    <div class="min-h-screen bg-gray-100">
        <!-- Navbar -->
        <nav class="bg-white shadow">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="flex h-16 justify-between">
                    <!-- Left: brand + links -->
                    <div class="flex items-center space-x-8">
                        <router-link
                            :to="{ name: 'dashboard' }"
                            class="text-lg font-bold text-gray-800"
                        >
                            Inventory Search
                        </router-link>

                        <router-link
                            :to="{ name: 'inventory' }"
                            class="text-sm font-medium text-gray-600 hover:text-gray-900"
                            active-class="text-blue-600"
                        >
                            Inventory
                        </router-link>

                        <template v-if="auth.isAdmin">
                            <router-link
                                :to="{ name: 'admin.users' }"
                                class="text-sm font-medium text-gray-600 hover:text-gray-900"
                                active-class="text-blue-600"
                            >
                                Users
                            </router-link>
                            <router-link
                                :to="{ name: 'admin.imports' }"
                                class="text-sm font-medium text-gray-600 hover:text-gray-900"
                                active-class="text-blue-600"
                            >
                                Import Logs
                            </router-link>
                        </template>
                    </div>

                    <!-- Right: user info + logout -->
                    <div class="flex items-center space-x-4">
                        <div class="text-sm text-gray-600">
                            {{ auth.user?.name }}
                            <span class="ml-1 inline-flex items-center rounded-full px-2 py-0.5 text-xs font-medium"
                                  :class="auth.isAdmin ? 'bg-red-100 text-red-700' : 'bg-green-100 text-green-700'"
                            >
                                {{ auth.role }}
                            </span>
                        </div>
                        <button
                            @click="handleLogout"
                            class="rounded-md bg-gray-200 px-3 py-1.5 text-sm font-medium text-gray-700 hover:bg-gray-300"
                        >
                            Logout
                        </button>
                    </div>
                </div>
            </div>
        </nav>

        <!-- Page content -->
        <main class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8">
            <router-view />
        </main>
    </div>
</template>

<script setup>
import { useRouter } from 'vue-router';
import { useAuthStore } from '../stores/auth';

const auth = useAuthStore();
const router = useRouter();

async function handleLogout() {
    await auth.logout();
    router.push({ name: 'login' });
}
</script>
