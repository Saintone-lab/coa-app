<template>
    <div>
        <!-- Header  -->
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-xl font-bold text-gray-800">Categories</h2>
            <button @click="openCreateModal"
                class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm font-medium flex items-center gap-2">
                <i class="mdi mdi-plus text-lg"></i>
                Add Category
            </button>
        </div>

        <!-- Loading -->
        <div v-if="pending" class="text-center py-10 text-gray-500">
            <i class="mdi mdi-loading mdi-spin text-3xl"></i>
            <p class="mt-2">Loading categories...</p>
        </div>

        <!-- Error -->
        <div v-else-if="error" class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg">
            Failed to load categories. Please try again.
        </div>

        <!-- Table -->
        <div v-else class="bg-white rounded-lg shadow overflow-hidden">
            <table class="w-full text-sm text-left">
                <thead class="bg-gray-50 text-gray-600 uppercase">
                    <tr>
                        <th class="px-6 py-3">No</th>
                        <th class="px-6 py-3">Name</th>
                        <th class="px-6 py-3 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    <tr v-if="categories.length === 0">
                        <td colspan="3" class="px-6 py-8 text-center text-gray-400">
                            No categories found. Add one to get started.
                        </td>
                    </tr>
                    <tr v-for="(item, index) in categories" :key="item.id" class="hover:bg-gray-50">
                        <td class="px-6 py-3 text-gray-500">{{ index + 1 }}</td>
                        <td class="px-6 py-3 font-medium text-gray-800">{{ item.name }}</td>
                        <td class="px-6 py-3 text-right">
                            <button @click="openEditModal(item)" class="text-blue-600 hover:text-blue-800 mr-3"
                                title="Edit">
                                <i class="mdi mdi-pencil-outline text-lg"></i>
                            </button>
                            <button @click="confirmDelete(item)" class="text-red-600 hover:text-red-800" title="Delete">
                                <i class="mdi mdi-trash-can-outline text-lg"></i>
                            </button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
        
        <!-- Modal -->
        <CategoryModal  @success="refresh"/>
    </div>
</template>

<script setup lang="ts">
import CategoryModal from '~/components/CategoryModal.vue'

const config = useRuntimeConfig()

interface Category {
    id: number
    name: string
}

const { data, pending, error, refresh } = await useFetch<{ data: Category[] }>(
    `${config.public.apiBase}/categories`,
    { headers: { Accept: 'application/json' } }
)

const categories = computed(() => data.value?.data ?? [])

const confirmDelete = async (item: Category) => {
    if (!confirm(`Delete category "${item.name}"?`)) return

    try {
        await $fetch(`${config.public.apiBase}/categories/${item.id}`, {
            method: 'DELETE',
            headers: { Accept: 'application/json' },
        })
        await refresh()
    } catch (err: any) {
        alert(err?.data?.message ?? 'Failed to delete category.')
    }
}

const showModal = useState('showModal', () => false)
const isEditMode = useState('isEditMode', () => false)
const formErrors = useState<Record<string, string[]>>(
    'categoryFormErrors',
    () => ({})
)

const editingId = useState<number | null>(
    'categoryEditingId',
    () => null
)

const form = useState(
    'categoryForm',
    () => ({
        name: '',
    })
)

const openCreateModal = () => {
    isEditMode.value = false
    form.value.name = ''
    formErrors.value = {}
    showModal.value = true
    console.log("create Modal");
}
const openEditModal = (item: Category) => {
    isEditMode.value = true
    editingId.value = item.id
    form.value.name = item.name
    formErrors.value = {}
    showModal.value = true

    console.log('edit Modal', item)
}
</script>