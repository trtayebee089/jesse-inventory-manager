<template>
    <div class="flex min-h-[60vh] items-center justify-center">
        <div class="text-center">
            <h1 class="text-4xl font-bold text-gray-800">403</h1>
            <p class="mt-2 text-gray-500">You do not have permission to access this page.</p>
            <router-link
                :to="{ name: 'dashboard' }"
                class="mt-4 inline-block rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700"
            >
                Back to Dashboard
            </router-link>
        </div>
    </div>
</template>

<script setup>
</script>
