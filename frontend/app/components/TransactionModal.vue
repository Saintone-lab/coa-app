<template>
    <div v-if="showModal" class="fixed inset-0 bg-black/40 flex items-center justify-center z-50"
        @click.self="closeModal">
        <div class="bg-white rounded-lg shadow-lg w-full max-w-md p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">
                {{ isEditMode ? 'Edit Transaction' : 'Add Transaction' }}
            </h3>

            <form @submit.prevent="submitForm">
                <!-- Date -->
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Date</label>
                    <input v-model="form.date" type="date"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500" />
                    <p v-if="formErrors.date" class="text-red-500 text-sm mt-1">{{ formErrors.date[0] }}</p>
                </div>

                <!-- Account dropdown -->
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Account</label>
                    <select v-model="form.account_id"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option :value="null" disabled>Select account</option>
                        <option v-for="account in accountOptions" :key="account.id" :value="account.id">
                            {{ account.code }} - {{ account.name }} ({{ account.type === 'income' ? 'Income' : 'Expense'
                            }})
                        </option>
                    </select>
                    <p v-if="formErrors.chart_of_account_id" class="text-red-500 text-xs mt-1">
                        {{ formErrors.chart_of_account_id[0] }}
                    </p>
                </div>

                <!-- Description -->
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Description</label>
                    <input v-model="form.desc" type="text"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"
                        placeholder="e.g. Gaji Karyawan Januari" />
                    <p v-if="formErrors.desc" class="text-red-500 text-sm mt-1">{{ formErrors.desc[0] }}
                    </p>
                </div>

                <!-- Debit & Credit -->
                    <div v-if="selectedAccount" class="mb-4 w-full">
                        <label class="block text-sm font-medium text-gray-700 mb-1">{{ selectedAccount.type === "income"
                            ? "Credit (Income)" : "Debit (Expense)" }}</label>
                        <input v-if="selectedAccount.type === 'income'" v-model.number="form.credit" type="number"
                            min="0"
                            class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"
                            placeholder="0" />
                        <input v-if="selectedAccount.type === 'expense'" v-model.number="form.debit" type="number"
                            min="0" max="50000000" @input="limitDebit"
                            class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"
                            placeholder="0" />
                        <p v-if="formErrors.debit" class="text-red-500 text-sm mt-1">{{ formErrors.debit[0] }}</p>
                        <p v-if="formErrors.credit" class="text-red-500 text-sm mt-1">{{ formErrors.credit[0] }}</p>
                    </div>
                    <!-- <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Credit</label>
                        <input v-model.number="form.credit" type="number" min="0"
                            class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"
                            placeholder="0" />
                        <p v-if="formErrors.credit" class="text-red-500 text-sm mt-1">{{ formErrors.credit[0] }}</p>
                    </div> -->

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

interface Account {
    id: number
    code: string
    name: string
    type: 'income' | 'expense'
}

const showModal = useState('showModal', () => false)
const isEditMode = useState('isEditMode', () => false)
const submitting = ref(false)

const formErrors = useState<Record<string, string[]>>(
    'transactionFormErrors',
    () => ({})
)

const editingId = useState<number | null>(
    'transactionEditingId',
    () => null
)

const form = useState(
    'transactionForm',
    () => ({
        account_id: null as number | null,
        desc: '',
        debit: null as number | null,
        credit: null as number | null,
        date: '',
    })
)

const { data: accountData } = await useFetch<{ data: Account[] }>(
    `${config.public.apiBase}/chart-of-accounts`,
    {
        headers: {
            Accept: 'application/json'
        }
    }
)

const accountOptions = computed(() => {
    return accountData.value?.data ?? []
})

const selectedAccount = computed(() => {
    return accountOptions.value.find(
        account => account.id === form.value.account_id
    ) ?? null
})

watch(selectedAccount, (account) => {
    if (!account) return

    if (account.type === 'income') {
        form.value.debit = 0
    }

    if (account.type === 'expense') {
        form.value.credit = 0
    }
})
const limitDebit = () => {
    if (form.value.debit === null) return

    form.value.debit = Math.min(
        Math.max(form.value.debit, 0),
        50000000
    )
}

const closeModal = () => {
    showModal.value = false
}

const submitForm = async () => {
    submitting.value = true
    formErrors.value = {}

    try {
        const url = isEditMode.value
            ? `${config.public.apiBase}/transactions/${editingId.value}`
            : `${config.public.apiBase}/transactions`

        await $fetch(url, {
            method: isEditMode.value ? 'PUT' : 'POST',
            headers: { Accept: 'application/json' },
            body: {
                date: form.value.date,
                chart_of_account_id: form.value.account_id,
                desc: form.value.desc,
                debit: form.value.debit,
                credit: form.value.credit,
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
