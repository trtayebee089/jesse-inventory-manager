<template>
    <div>
        <h1 class="text-2xl font-bold text-gray-800">Inventory</h1>

        <!-- Filters -->
        <div class="mt-4 rounded-lg bg-white p-4 shadow">
            <form @submit.prevent="applyFilters" class="grid gap-3 sm:grid-cols-2 lg:grid-cols-5">
                <div>
                    <label class="mb-1 block text-xs font-medium text-gray-500">SKU</label>
                    <input
                        v-model="filters.sku"
                        type="text"
                        placeholder="Search SKU..."
                        class="w-full rounded-md border border-gray-300 px-3 py-2 text-sm focus:border-blue-500 focus:ring-1 focus:ring-blue-500 focus:outline-none"
                    />
                </div>
                <div>
                    <label class="mb-1 block text-xs font-medium text-gray-500">Style</label>
                    <input
                        v-model="filters.style"
                        type="text"
                        placeholder="Search style..."
                        class="w-full rounded-md border border-gray-300 px-3 py-2 text-sm focus:border-blue-500 focus:ring-1 focus:ring-blue-500 focus:outline-none"
                    />
                </div>
                <div>
                    <label class="mb-1 block text-xs font-medium text-gray-500">Color</label>
                    <input
                        v-model="filters.color"
                        type="text"
                        placeholder="Search color..."
                        class="w-full rounded-md border border-gray-300 px-3 py-2 text-sm focus:border-blue-500 focus:ring-1 focus:ring-blue-500 focus:outline-none"
                    />
                </div>
                <div>
                    <label class="mb-1 block text-xs font-medium text-gray-500">Roll / Lot</label>
                    <input
                        v-model="filters.roll_lot"
                        type="text"
                        placeholder="Search roll/lot..."
                        class="w-full rounded-md border border-gray-300 px-3 py-2 text-sm focus:border-blue-500 focus:ring-1 focus:ring-blue-500 focus:outline-none"
                    />
                </div>
                <div class="flex items-end space-x-2">
                    <button
                        type="submit"
                        class="rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700"
                    >
                        Search
                    </button>
                    <button
                        type="button"
                        @click="clearFilters"
                        class="rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50"
                    >
                        Clear
                    </button>
                </div>
            </form>
        </div>

        <!-- Table -->
        <div class="mt-4 overflow-hidden rounded-lg bg-white shadow">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">SKU</th>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Qty</th>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Style</th>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Color</th>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Roll / Lot</th>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Last Synced</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    <!-- Loading -->
                    <tr v-if="loading">
                        <td colspan="6" class="px-6 py-12 text-center text-sm text-gray-400">
                            Loading inventory...
                        </td>
                    </tr>

                    <!-- Empty -->
                    <tr v-else-if="items.length === 0">
                        <td colspan="6" class="px-6 py-12 text-center">
                            <p class="text-sm font-medium text-gray-500">No inventory items found</p>
                            <p class="mt-1 text-xs text-gray-400" v-if="hasActiveFilters">
                                Try adjusting your filters
                            </p>
                            <p class="mt-1 text-xs text-gray-400" v-else>
                                Items will appear here after an FTP sync
                            </p>
                        </td>
                    </tr>

                    <!-- Rows -->
                    <tr v-for="item in items" :key="item.id" class="hover:bg-gray-50">
                        <td class="whitespace-nowrap px-6 py-4 text-sm font-medium text-gray-900">{{ item.sku }}</td>
                        <td class="whitespace-nowrap px-6 py-4 text-sm text-gray-700">{{ item.qty }}</td>
                        <td class="whitespace-nowrap px-6 py-4 text-sm text-gray-500">{{ item.style ?? '—' }}</td>
                        <td class="whitespace-nowrap px-6 py-4 text-sm text-gray-500">{{ item.color ?? '—' }}</td>
                        <td class="whitespace-nowrap px-6 py-4 text-sm text-gray-500">{{ item.roll_lot ?? '—' }}</td>
                        <td class="whitespace-nowrap px-6 py-4 text-sm text-gray-400">{{ item.last_synced_at ?? '—' }}</td>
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
import { reactive, computed, onMounted } from 'vue';
import { useInventory } from '../composables/useInventory';

const { items, pagination, loading, fetchItems } = useInventory();

const filters = reactive({
    sku: '',
    style: '',
    color: '',
    roll_lot: '',
});

let currentPage = 1;

const hasActiveFilters = computed(() =>
    filters.sku || filters.style || filters.color || filters.roll_lot
);

function buildParams() {
    const params = { page: currentPage };
    if (filters.sku) params.sku = filters.sku;
    if (filters.style) params.style = filters.style;
    if (filters.color) params.color = filters.color;
    if (filters.roll_lot) params.roll_lot = filters.roll_lot;
    return params;
}

function applyFilters() {
    currentPage = 1;
    fetchItems(buildParams());
}

function clearFilters() {
    filters.sku = '';
    filters.style = '';
    filters.color = '';
    filters.roll_lot = '';
    currentPage = 1;
    fetchItems(buildParams());
}

function goToPage(page) {
    currentPage = page;
    fetchItems(buildParams());
}

onMounted(() => fetchItems(buildParams()));
</script>
