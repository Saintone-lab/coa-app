<template>
    <div v-if="showModal" class="fixed inset-0 bg-black/40 flex items-center justify-center z-50"
        @click.self="closeModal">
        <div class="bg-white rounded-lg shadow-lg w-full max-w-md p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">
                {{ isEditMode ? 'Edit Category' : 'Add Category' }}
            </h3>

            <form @submit.prevent="submitForm">
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Name</label>
                    <input v-model="form.name" type="text"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"
                        placeholder="e.g. Salary" />
                    <p v-if="formErrors.name" class="text-red-500 text-xs mt-1">{{ formErrors.name[0] }}</p>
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

// Modal state
const showModal = useState('showModal', () => false)
const isEditMode = useState('isEditMode', () => false)
const submitting = ref(false)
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
const closeModal = () => {
    showModal.value = false
}

const submitForm = async () => {
    submitting.value = true
    formErrors.value = {}

    try {
        const url = isEditMode.value
            ? `${config.public.apiBase}/categories/${editingId.value}`
            : `${config.public.apiBase}/categories`

        const response = await $fetch(url, {
            method: isEditMode.value ? 'PUT' : 'POST',
            headers: { Accept: 'application/json' },
            body: { name: form.value.name },
        })
        console.log("Update Response: ", response);
        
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
