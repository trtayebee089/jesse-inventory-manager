import { ref } from 'vue';
import axios from 'axios';

export function useUsers() {
    const users = ref([]);
    const pagination = ref({});
    const loading = ref(false);

    async function fetchUsers(params = {}) {
        loading.value = true;
        try {
            const { data } = await axios.get('/api/admin/users', { params });
            users.value = data.data;
            pagination.value = {
                currentPage: data.current_page,
                lastPage: data.last_page,
                perPage: data.per_page,
                total: data.total,
            };
        } finally {
            loading.value = false;
        }
    }

    async function createUser(form) {
        const { data } = await axios.post('/api/admin/users', form);
        return data;
    }

    async function updateUser(id, form) {
        const { data } = await axios.put(`/api/admin/users/${id}`, form);
        return data;
    }

    async function deleteUser(id) {
        const { data } = await axios.delete(`/api/admin/users/${id}`);
        return data;
    }

    return {
        users,
        pagination,
        loading,
        fetchUsers,
        createUser,
        updateUser,
        deleteUser,
    };
}
