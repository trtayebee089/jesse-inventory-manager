<template>
    <div>
        <h1 class="text-2xl font-bold text-gray-800">Import Logs</h1>
        <p class="mt-2 text-gray-500">FTP sync history and file import statuses.</p>

        <div class="mt-4 overflow-hidden rounded-lg bg-white shadow">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Filename</th>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Status</th>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Rows</th>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">OK</th>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Failed</th>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Processed</th>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Error</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    <tr v-if="loading">
                        <td colspan="7" class="px-6 py-12 text-center text-sm text-gray-400">Loading...</td>
                    </tr>
                    <tr v-else-if="imports.length === 0">
                        <td colspan="7" class="px-6 py-12 text-center">
                            <p class="text-sm font-medium text-gray-500">No import logs yet</p>
                            <p class="mt-1 text-xs text-gray-400">Run <code class="rounded bg-gray-100 px-1 py-0.5">php artisan inventory:sync-ftp</code> or wait for the hourly cron</p>
                        </td>
                    </tr>
                    <tr v-for="item in imports" :key="item.id" class="hover:bg-gray-50">
                        <td class="whitespace-nowrap px-6 py-4 text-sm font-medium text-gray-900">{{ item.filename }}</td>
                        <td class="whitespace-nowrap px-6 py-4 text-sm">
                            <span
                                class="inline-flex rounded-full px-2 py-0.5 text-xs font-medium"
                                :class="statusClass(item.status)"
                            >
                                {{ item.status }}
                            </span>
                        </td>
                        <td class="whitespace-nowrap px-6 py-4 text-sm text-gray-500">{{ item.total_rows }}</td>
                        <td class="whitespace-nowrap px-6 py-4 text-sm text-green-600">{{ item.success_rows }}</td>
                        <td class="whitespace-nowrap px-6 py-4 text-sm text-red-600">{{ item.failed_rows }}</td>
                        <td class="whitespace-nowrap px-6 py-4 text-sm text-gray-400">{{ item.processed_at ?? '—' }}</td>
                        <td class="max-w-xs truncate px-6 py-4 text-sm text-red-500" :title="item.error_message">
                            {{ item.error_message ?? '—' }}
                        </td>
                    </tr>
                </tbody>
            </table>

            <!-- Pagination -->
            <div v-if="pagination.lastPage > 1" class="flex items-center justify-between border-t border-gray-200 bg-white px-6 py-3">
                <p class="text-sm text-gray-500">
                    Showing {{ pagination.from }}–{{ pagination.to }} of {{ pagination.total }}
                </p>
                <div class="space-x-2">
                    <button
                        @click="goToPage(pagination.currentPage - 1)"
                        :disabled="pagination.currentPage <= 1"
                        class="rounded-md border border-gray-300 bg-white px-3 py-1.5 text-sm hover:bg-gray-50 disabled:opacity-50"
                    >
                        Previous
                    </button>
                    <button
                        @click="goToPage(pagination.currentPage + 1)"
                        :disabled="pagination.currentPage >= pagination.lastPage"
                        class="rounded-md border border-gray-300 bg-white px-3 py-1.5 text-sm hover:bg-gray-50 disabled:opacity-50"
                    >
                        Next
                    </button>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { onMounted } from 'vue';
import { useImportFiles } from '../../composables/useImportFiles';

const { imports, pagination, loading, fetchImports } = useImportFiles();

let currentPage = 1;

function goToPage(page) {
    currentPage = page;
    fetchImports({ page });
}

function statusClass(status) {
    return {
        completed: 'bg-green-100 text-green-700',
        failed: 'bg-red-100 text-red-700',
        processing: 'bg-yellow-100 text-yellow-700',
        pending: 'bg-gray-100 text-gray-600',
    }[status] ?? 'bg-gray-100 text-gray-600';
}

onMounted(() => fetchImports());
</script>
