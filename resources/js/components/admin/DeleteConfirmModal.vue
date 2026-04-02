<template>
    <div class="fixed inset-0 z-50 flex items-center justify-center">
        <!-- Backdrop -->
        <div class="fixed inset-0 bg-black/50" @click="$emit('close')"></div>

        <!-- Modal -->
        <div class="relative z-10 w-full max-w-sm rounded-lg bg-white p-6 shadow-xl">
            <h2 class="text-lg font-semibold text-gray-800">Delete User</h2>
            <p class="mt-2 text-sm text-gray-600">
                Are you sure you want to delete <strong>{{ user.name }}</strong> ({{ user.email }})?
                This action cannot be undone.
            </p>

            <div
                v-if="errorMessage"
                class="mt-3 rounded border border-red-300 bg-red-50 px-4 py-3 text-sm text-red-700"
            >
                {{ errorMessage }}
            </div>

            <div class="mt-5 flex justify-end space-x-3">
                <button
                    @click="$emit('close')"
                    class="rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50"
                >
                    Cancel
                </button>
                <button
                    @click="handleDelete"
                    :disabled="deleting"
                    class="rounded-md bg-red-600 px-4 py-2 text-sm font-medium text-white hover:bg-red-700 disabled:opacity-50"
                >
                    {{ deleting ? 'Deleting...' : 'Delete' }}
                </button>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref } from 'vue';
import { useUsers } from '../../composables/useUsers';

const props = defineProps({
    user: { type: Object, required: true },
});

const emit = defineEmits(['close', 'confirmed']);

const { deleteUser } = useUsers();

const deleting = ref(false);
const errorMessage = ref('');

async function handleDelete() {
    deleting.value = true;
    errorMessage.value = '';

    try {
        await deleteUser(props.user.id);
        emit('confirmed');
    } catch (e) {
        errorMessage.value = e.response?.data?.message ?? 'Failed to delete user.';
    } finally {
        deleting.value = false;
    }
}
</script>
