import { ref } from 'vue';
import axios from 'axios';

export function useImportFiles() {
    const imports = ref([]);
    const pagination = ref({});
    const loading = ref(false);

    async function fetchImports(params = {}) {
        loading.value = true;
        try {
            const { data } = await axios.get('/api/admin/import-files', { params });
            imports.value = data.data;
            pagination.value = {
                currentPage: data.current_page,
                lastPage: data.last_page,
                total: data.total,
                from: data.from,
                to: data.to,
            };
        } finally {
            loading.value = false;
        }
    }

    return {
        imports,
        pagination,
        loading,
        fetchImports,
    };
}
