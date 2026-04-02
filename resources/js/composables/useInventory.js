import { ref } from 'vue';
import axios from 'axios';

export function useInventory() {
    const items = ref([]);
    const pagination = ref({});
    const loading = ref(false);

    async function fetchItems(params = {}) {
        loading.value = true;
        try {
            const { data } = await axios.get('/api/inventory', { params });
            items.value = data.data;
            pagination.value = {
                currentPage: data.current_page,
                lastPage: data.last_page,
                perPage: data.per_page,
                total: data.total,
                from: data.from,
                to: data.to,
            };
        } finally {
            loading.value = false;
        }
    }

    return {
        items,
        pagination,
        loading,
        fetchItems,
    };
}
