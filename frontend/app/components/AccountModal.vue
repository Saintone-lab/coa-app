<template>
    <div v-if="showModal" class="fixed inset-0 bg-black/40 flex items-center justify-center z-50"
        @click.self="closeModal">
        <div class="bg-white rounded-lg shadow-lg w-full max-w-md p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">
                {{ isEditMode ? 'Edit Account' : 'Add Account' }}
            </h3>

            <form @submit.prevent="submitForm">
                <!-- Code -->
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Code</label>
                    <input v-model="form.code" type="text"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"
                        placeholder="e.g. 401" />
                    <p v-if="formErrors.code" class="text-red-500 text-xs mt-1">{{ formErrors.code[0] }}</p>
                </div>

                <!-- Name -->
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Name</label>
                    <input v-model="form.name" type="text"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"
                        placeholder="e.g. Gaji Karyawan" />
                    <p v-if="formErrors.name" class="text-red-500 text-xs mt-1">{{ formErrors.name[0] }}</p>
                </div>

                <!-- Category dropdown -->
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Category</label>
                    <select v-model="form.category_coa_id"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option :value="null" disabled>Select category</option>
                        <option v-for="category in categoryOptions" :key="category.id" :value="category.id">
                            {{ category.name }}
                        </option>
                    </select>
                    <p v-if="formErrors.category_coa_id" class="text-red-500 text-xs mt-1">
                        {{ formErrors.category_coa_id[0] }}
                    </p>
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Type</label>
                    <select v-model="form.type"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option :value="null" disabled>Select Type</option>
                        <option value="income">
                            income
                        </option>
                        <option value="expense">
                            expense
                        </option>
                    </select>
                </div>

                <div class="flex justify-end gap-2 mt-6">
                    <button type="button" @click="closeModal"
                        class="px-4 py-2 text-sm font-medium text-gray-600 hover:bg-gray-100 rounded-lg">
                        Cancel
                    </button>
                    <button type="submit" :disabled="submitting"
                        class="px-4 py-2 text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 rounded-lg disabled:opacity-50">
                        {{ submitting ? 'Saving...' : 'Save' }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</template>

<script setup lang="ts">
const config = useRuntimeConfig()
const emit = defineEmits<{
    success: []
}>()
const { data: categoryData } = await useFetch<{ data: Category[] }>(
    `${config.public.apiBase}/categories`,
    { headers: { Accept: 'application/json' } }
)
interface Category {
    id: number
    name: string
}

const categoryOptions = computed(() => categoryData.value?.data ?? [])

// Modal state
const showModal = useState('showModal', () => false)
const isEditMode = useState('isEditMode', () => false)
const submitting = ref(false)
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
const closeModal = () => {
    showModal.value = false
}

const submitForm = async () => {
    submitting.value = true
    formErrors.value = {}

    try {
        const url = isEditMode.value
            ? `${config.public.apiBase}/chart-of-accounts/${editingId.value}`
            : `${config.public.apiBase}/chart-of-accounts`

        const response = await $fetch(url, {
            method: isEditMode.value ? 'PUT' : 'POST',
            headers: { Accept: 'application/json' },
            body: { 
                code: form.value.code, 
                name: form.value.name, 
                category_coa_id: form.value.category_coa_id, 
            },
        })

        closeModal()
        emit('success')
    } catch (err: any) {
        if (err?.data?.errors) {
            formErrors.value = err.data.errors
        } else {
            alert('Something went wrong. Please try again.')
        }
    } finally {
        submitting.value = false
    }
}
</script>
