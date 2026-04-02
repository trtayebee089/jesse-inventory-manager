<template>
    <div>
        <div class="flex items-center justify-between">
            <h1 class="text-2xl font-bold text-gray-800">User Management</h1>
            <button
                @click="openCreateModal"
                class="rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700"
            >
                Add User
            </button>
        </div>

        <!-- Search -->
        <div class="mt-4">
            <input
                v-model="search"
                @input="debouncedFetch"
                type="text"
                placeholder="Search by name or email..."
                class="w-full max-w-sm rounded-md border border-gray-300 px-3 py-2 text-sm shadow-sm focus:border-blue-500 focus:ring-1 focus:ring-blue-500 focus:outline-none"
            />
        </div>

        <!-- Table -->
        <div class="mt-4 overflow-hidden rounded-lg bg-white shadow">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Name</th>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Email</th>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Role</th>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Created</th>
                        <th class="px-6 py-3 text-right text-xs font-medium uppercase tracking-wider text-gray-500">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    <tr v-if="loading" >
                        <td colspan="5" class="px-6 py-8 text-center text-sm text-gray-400">Loading...</td>
                    </tr>
                    <tr v-else-if="users.length === 0">
                        <td colspan="5" class="px-6 py-8 text-center text-sm text-gray-400">No users found.</td>
                    </tr>
                    <tr v-for="user in users" :key="user.id" class="hover:bg-gray-50">
                        <td class="whitespace-nowrap px-6 py-4 text-sm font-medium text-gray-900">{{ user.name }}</td>
                        <td class="whitespace-nowrap px-6 py-4 text-sm text-gray-500">{{ user.email }}</td>
                        <td class="whitespace-nowrap px-6 py-4 text-sm">
                            <span
                                class="inline-flex rounded-full px-2 py-0.5 text-xs font-medium"
                                :class="user.role === 'admin' ? 'bg-red-100 text-red-700' : 'bg-green-100 text-green-700'"
                            >
                                {{ user.role }}
                            </span>
                        </td>
                        <td class="whitespace-nowrap px-6 py-4 text-sm text-gray-500">{{ user.created_at }}</td>
                        <td class="whitespace-nowrap px-6 py-4 text-right text-sm">
                            <button
                                @click="openEditModal(user)"
                                class="font-medium text-blue-600 hover:text-blue-800"
                            >
                                Edit
                            </button>
                            <button
                                @click="confirmDelete(user)"
                                class="ml-3 font-medium text-red-600 hover:text-red-800"
                            >
                                Delete
                            </button>
                        </td>
                    </tr>
                </tbody>
            </table>

            <!-- Pagination -->
            <div v-if="pagination.lastPage > 1" class="flex items-center justify-between border-t border-gray-200 bg-white px-6 py-3">
                <p class="text-sm text-gray-500">
                    Page {{ pagination.currentPage }} of {{ pagination.lastPage }}
                    ({{ pagination.total }} total)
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

        <!-- Create/Edit Modal -->
        <UserFormModal
            v-if="showFormModal"
            :user="editingUser"
            @close="showFormModal = false"
            @saved="onUserSaved"
        />

        <!-- Delete Confirmation Modal -->
        <DeleteConfirmModal
            v-if="showDeleteModal"
            :user="deletingUser"
            @close="showDeleteModal = false"
            @confirmed="onDeleteConfirmed"
        />
    </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import { useUsers } from '../../composables/useUsers';
import UserFormModal from '../../components/admin/UserFormModal.vue';
import DeleteConfirmModal from '../../components/admin/DeleteConfirmModal.vue';

const { users, pagination, loading, fetchUsers } = useUsers();

const search = ref('');
const currentPage = ref(1);

// Modal state
const showFormModal = ref(false);
const editingUser = ref(null);
const showDeleteModal = ref(false);
const deletingUser = ref(null);

let debounceTimer = null;

function debouncedFetch() {
    clearTimeout(debounceTimer);
    debounceTimer = setTimeout(() => {
        currentPage.value = 1;
        loadUsers();
    }, 300);
}

function loadUsers() {
    fetchUsers({
        search: search.value || undefined,
        page: currentPage.value,
    });
}

function goToPage(page) {
    currentPage.value = page;
    loadUsers();
}

function openCreateModal() {
    editingUser.value = null;
    showFormModal.value = true;
}

function openEditModal(user) {
    editingUser.value = { ...user };
    showFormModal.value = true;
}

function confirmDelete(user) {
    deletingUser.value = user;
    showDeleteModal.value = true;
}

function onUserSaved() {
    showFormModal.value = false;
    loadUsers();
}

function onDeleteConfirmed() {
    showDeleteModal.value = false;
    loadUsers();
}

onMounted(loadUsers);
</script>
