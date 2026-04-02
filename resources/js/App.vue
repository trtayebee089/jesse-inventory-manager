<template>
    <div v-if="auth.loading" class="flex min-h-screen items-center justify-center bg-gray-100">
        <p class="text-gray-400">Loading...</p>
    </div>
    <router-view v-else />
</template>

<script setup>
import { useAuthStore } from './stores/auth';

const auth = useAuthStore();
</script>
