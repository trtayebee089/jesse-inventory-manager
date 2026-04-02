<template>
    <div>
        <h1 class="text-2xl font-bold text-gray-800">Dashboard</h1>
        <p class="mt-2 text-gray-500">
            Welcome back, {{ auth.user?.name }}.
            You are logged in as <strong>{{ auth.role }}</strong>.
        </p>

        <div class="mt-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
            <router-link
                :to="{ name: 'inventory' }"
                class="rounded-lg bg-white p-6 shadow hover:shadow-md"
            >
                <h2 class="text-lg font-semibold text-gray-700">Inventory</h2>
                <p class="mt-1 text-sm text-gray-500">Search and view inventory items</p>
            </router-link>

            <router-link
                v-if="auth.isAdmin"
                :to="{ name: 'admin.users' }"
                class="rounded-lg bg-white p-6 shadow hover:shadow-md"
            >
                <h2 class="text-lg font-semibold text-gray-700">User Management</h2>
                <p class="mt-1 text-sm text-gray-500">Create, edit, and manage users</p>
            </router-link>

            <router-link
                v-if="auth.isAdmin"
                :to="{ name: 'admin.imports' }"
                class="rounded-lg bg-white p-6 shadow hover:shadow-md"
            >
                <h2 class="text-lg font-semibold text-gray-700">Import Logs</h2>
                <p class="mt-1 text-sm text-gray-500">View FTP sync history and status</p>
            </router-link>
        </div>
    </div>
</template>

<script setup>
import { useAuthStore } from '../stores/auth';

const auth = useAuthStore();
</script>
