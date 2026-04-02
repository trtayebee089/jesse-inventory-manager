<template>
    <div class="fixed inset-0 z-50 flex items-center justify-center">
        <!-- Backdrop -->
        <div class="fixed inset-0 bg-black/50" @click="$emit('close')"></div>

        <!-- Modal -->
        <div class="relative z-10 w-full max-w-md rounded-lg bg-white p-6 shadow-xl">
            <h2 class="text-lg font-semibold text-gray-800">
                {{ isEditing ? 'Edit User' : 'Create User' }}
            </h2>

            <div
                v-if="errorMessage"
                class="mt-3 rounded border border-red-300 bg-red-50 px-4 py-3 text-sm text-red-700"
            >
                {{ errorMessage }}
            </div>

            <form @submit.prevent="handleSubmit" class="mt-4 space-y-4">
                <div>
                    <label class="mb-1 block text-sm font-medium text-gray-700">Name</label>
                    <input
                        v-model="form.name"
                        type="text"
                        required
                        class="w-full rounded-md border border-gray-300 px-3 py-2 text-sm focus:border-blue-500 focus:ring-1 focus:ring-blue-500 focus:outline-none"
                    />
                    <p v-if="errors.name" class="mt-1 text-xs text-red-600">{{ errors.name[0] }}</p>
                </div>

                <div>
                    <label class="mb-1 block text-sm font-medium text-gray-700">Email</label>
                    <input
                        v-model="form.email"
                        type="email"
                        required
                        class="w-full rounded-md border border-gray-300 px-3 py-2 text-sm focus:border-blue-500 focus:ring-1 focus:ring-blue-500 focus:outline-none"
                    />
                    <p v-if="errors.email" class="mt-1 text-xs text-red-600">{{ errors.email[0] }}</p>
                </div>

                <div>
                    <label class="mb-1 block text-sm font-medium text-gray-700">
                        Password
                        <span v-if="isEditing" class="font-normal text-gray-400">(leave blank to keep current)</span>
                    </label>
                    <input
                        v-model="form.password"
                        type="password"
                        :required="!isEditing"
                        class="w-full rounded-md border border-gray-300 px-3 py-2 text-sm focus:border-blue-500 focus:ring-1 focus:ring-blue-500 focus:outline-none"
                    />
                    <p v-if="errors.password" class="mt-1 text-xs text-red-600">{{ errors.password[0] }}</p>
                </div>

                <div>
                    <label class="mb-1 block text-sm font-medium text-gray-700">Role</label>
                    <select
                        v-model="form.role"
                        required
                        class="w-full rounded-md border border-gray-300 px-3 py-2 text-sm focus:border-blue-500 focus:ring-1 focus:ring-blue-500 focus:outline-none"
                    >
                        <option value="user">User</option>
                        <option value="admin">Admin</option>
                    </select>
                    <p v-if="errors.role" class="mt-1 text-xs text-red-600">{{ errors.role[0] }}</p>
                </div>

                <div class="flex justify-end space-x-3 pt-2">
                    <button
                        type="button"
                        @click="$emit('close')"
                        class="rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50"
                    >
                        Cancel
                    </button>
                    <button
                        type="submit"
                        :disabled="submitting"
                        class="rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700 disabled:opacity-50"
                    >
                        {{ submitting ? 'Saving...' : (isEditing ? 'Update' : 'Create') }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</template>

<script setup>
import { reactive, ref, computed } from 'vue';
import { useUsers } from '../../composables/useUsers';

const props = defineProps({
    user: { type: Object, default: null },
});

const emit = defineEmits(['close', 'saved']);

const { createUser, updateUser } = useUsers();

const isEditing = computed(() => !!props.user);

const form = reactive({
    name: props.user?.name ?? '',
    email: props.user?.email ?? '',
    password: '',
    role: props.user?.role ?? 'user',
});

const submitting = ref(false);
const errorMessage = ref('');
const errors = ref({});

async function handleSubmit() {
    submitting.value = true;
    errorMessage.value = '';
    errors.value = {};

    try {
        if (isEditing.value) {
            const payload = { ...form };
            if (!payload.password) delete payload.password;
            await updateUser(props.user.id, payload);
        } else {
            await createUser(form);
        }
        emit('saved');
    } catch (e) {
        if (e.response?.status === 422) {
            errors.value = e.response.data.errors ?? {};
            errorMessage.value = e.response.data.message ?? 'Validation failed.';
        } else {
            errorMessage.value = e.response?.data?.message ?? 'Something went wrong.';
        }
    } finally {
        submitting.value = false;
    }
}
</script>
