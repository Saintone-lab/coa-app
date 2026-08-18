<template>
    <div>
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-xl font-bold text-gray-800">Transactions</h2>
            <button @click="openCreateModal"
                class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm font-medium flex items-center gap-2">
                <i class="mdi mdi-plus text-lg"></i>
                Add Transaction
            </button>
        </div>

        <div v-if="pending" class="text-center py-10 text-gray-500">
            <i class="mdi mdi-loading mdi-spin text-3xl"></i>
            <p class="mt-2">Loading transactions...</p>
        </div>

        <div v-else-if="error" class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg">
            Failed to load transactions. Please try again.
        </div>

        <div v-else class="bg-white rounded-lg shadow overflow-hidden">
            <table class="w-full text-sm text-left">
                <thead class="bg-gray-50 text-gray-600 uppercase text-xs">
                    <tr>
                        <th class="px-6 py-3">Date</th>
                        <th class="px-6 py-3">Account</th>
                        <th class="px-6 py-3">Description</th>
                        <th class="px-6 py-3 text-right">Debit</th>
                        <th class="px-6 py-3 text-right">Credit</th>
                        <th class="px-6 py-3 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    <tr v-if="transactions.length === 0">
                        <td colspan="6" class="px-6 py-8 text-center text-gray-400">
                            No transactions found. Add one to get started.
                        </td>
                    </tr>
                    <tr v-for="item in transactions" :key="item.id" class="hover:bg-gray-50">
                        <td class="px-6 py-3 text-gray-600">{{ item.date }}</td>
                        <td class="px-6 py-3">
                            <div class="font-medium text-gray-800">{{ item.account?.name }}</div>
                            <div class="text-xs text-gray-400">{{ item.account?.code }}</div>
                        </td>
                        <td class="px-6 py-3 text-gray-600">{{ item.desc }}</td>
                        <td class="px-6 py-3 text-right text-red-600">
                            {{ item.debit > 0 ? formatCurrency(item.debit) : '-' }}
                        </td>
                        <td class="px-6 py-3 text-right text-green-600">
                            {{ item.credit > 0 ? formatCurrency(item.credit) : '-' }}
                        </td>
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

        <TransactionModal @success="refresh" />
    </div>
</template>

<script setup lang="ts">
import { computed } from 'vue'
import TransactionModal from '~/components/TransactionModal.vue'

const config = useRuntimeConfig()

interface Account {
    id: number
    code: string
    name: string
}

interface Transaction {
    id: number
    date: string
    account: Account | null
    desc: string
    debit: number
    credit: number
}

// Fetch transactions
const { data, pending, error, refresh } = await useFetch<{ data: Transaction[] }>(
    `${config.public.apiBase}/transactions`,
    { headers: { Accept: 'application/json' } }
)
const transactions = computed(() => data.value?.data ?? [])
// Modal state
const showModal = useState('showModal', () => false)
const isEditMode = useState('isEditMode', () => false)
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

const openCreateModal = () => {
    isEditMode.value = false
    form.value.desc = ''
    form.value.debit = 0
    form.value.credit = 0
    form.value.account_id = null
    form.value.date = ''
    formErrors.value = {}
    showModal.value = true
}

const openEditModal = (item: Transaction) => {
    isEditMode.value = true
    editingId.value = item.id
    form.value.desc = item.desc
    form.value.debit = item.debit
    form.value.credit = item.credit
    form.value.account_id = item.account?.id ?? null
    form.value.date = item.date
    formErrors.value = {}
    showModal.value = true
}

const confirmDelete = async (item: Transaction) => {
    if (!confirm(`Delete transaction "${item.desc}"?`)) return

    try {
        await $fetch(`${config.public.apiBase}/transactions/${item.id}`, {
            method: 'DELETE',
            headers: { Accept: 'application/json' },
        })
        await refresh()
    } catch (err: any) {
        alert(err?.data?.message ?? 'Failed to delete transaction.')
    }
}

// Format IDR
const formatCurrency = (value: number) => {
    return new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency: 'IDR',
        minimumFractionDigits: 0,
    }).format(value)
}
</script>