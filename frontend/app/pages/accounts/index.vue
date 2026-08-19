<template>
    <div>
        <!-- Header  -->
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-xl font-bold text-gray-800">Chart Of Accounts</h2>
            <button @click="openCreateModal"
                class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm font-medium flex items-center gap-2">
                <i class="mdi mdi-plus text-lg"></i>
                Add Account
            </button>
        </div>

        <!-- Loading -->
        <div v-if="pending" class="text-center py-10 text-gray-500">
            <i class="mdi mdi-loading mdi-spin text-3xl"></i>
            <p class="mt-2">Loading Chart Of Accounts...</p>
        </div>

        <!-- Error -->
        <div v-else-if="error" class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg">
            Failed to load Chart Of Accounts. Please try again.
        </div>

        <!-- Table -->
        <div v-else class="bg-white rounded-lg shadow overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-gray-50 text-gray-600 uppercase">
                    <tr>
                        <th class="px-6 py-3">No</th>
                        <th class="px-6 py-3">Code</th>
                        <th class="px-6 py-3">type</th>
                        <th class="px-6 py-3">Name</th>
                        <th class="px-6 py-3">Categories</th>
                        <th class="px-6 py-3 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    <tr v-if="accounts.length === 0">
                        <td colspan="3" class="px-6 py-8 text-center text-gray-400">
                            No categories found. Add one to get started.
                        </td>
                    </tr>
                    <tr v-for="(item, index) in accounts" :key="item.id" class="hover:bg-gray-50">
                        <td class="px-6 py-3 text-gray-500">{{ index + 1 }}</td>
                        <td class="px-6 py-3 font-medium text-gray-800">{{ item.code }}</td>
                        <td class="px-6 py-3 font-medium text-gray-800">{{ item.type }}</td>
                        <td class="px-6 py-3 font-medium text-gray-800">{{ item.name }}</td>
                        <td class="px-6 py-3 font-medium text-gray-800">{{ item.category?.name }}</td>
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
        <AccountModal  @success="refresh"/>
    </div>
</template>

<script setup lang="ts">
import AccountModal from '~/components/AccountModal.vue'

const config = useRuntimeConfig()

interface Category {
  id: number
  name: string
}
interface ChartOfAccount {
    id: number
    code: string
    type: string
    name: string
    category: Category | null
}

const { data, pending, error, refresh } = await useFetch<{ data: ChartOfAccount[] }>(
    `${config.public.apiBase}/chart-of-accounts`,
    { headers: { Accept: 'application/json' } }
)

const accounts = computed(() => data.value?.data ?? [])

const confirmDelete = async (item: ChartOfAccount) => {
    if (!confirm(`Delete account "${item.name}"?`)) return

    try {
        await $fetch(`${config.public.apiBase}/chart-of-accounts/${item.id}`, {
            method: 'DELETE',
            headers: { Accept: 'application/json' },
        })
        await refresh()
    } catch (err: any) {
        alert(err?.data?.message ?? 'Failed to delete chart of account.')
    }
}

const showModal = useState('showModal', () => false)
const isEditMode = useState('isEditMode', () => false)
const formErrors = useState<Record<string, string[]>>(
    'accountFormErrors',
    () => ({})
)

const editingId = useState<number | null>(
    'accountEditingId',
    () => null
)

const form = useState(
    'accountForm',
    () => ({
        code: '',
        type: '',
        name: '',
        category_coa_id: null as number | null,
    })
)

const openCreateModal = () => {
    isEditMode.value = false
    form.value.code = ''
    form.value.type = ''
    form.value.name = ''
    form.value.category_coa_id = null
    formErrors.value = {}
    showModal.value = true
    console.log("create Modal");
}
const openEditModal = (item: ChartOfAccount) => {
    isEditMode.value = true
    editingId.value = item.id
    form.value.code = item.code
    form.value.type = item.type
    form.value.name = item.name
    form.value.category_coa_id = item.category?.id ?? null
    formErrors.value = {}
    showModal.value = true

    console.log('edit Modal', item.id)
}
</script>