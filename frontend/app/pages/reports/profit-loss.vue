<template>
  <div>
    <div class="flex items-center justify-between mb-6">
      <h2 class="text-xl font-bold text-gray-800">Profit/Loss Report</h2>

      <div class="flex items-center gap-3">
        <select
          v-model.number="selectedYear"
          class="border border-gray rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-dark-blue"
        >
          <option v-for="year in yearOptions" :key="year" :value="year">
            {{ year }}
          </option>
        </select>

        <button
          @click="exportExcel"
          :disabled="exporting"
          class="bg-green-600 hover:bg-green-800 text-white px-4 py-2 rounded-lg font-medium flex items-center gap-2 disabled:opacity-50"
        >
          <i class="mdi" :class="exporting ? 'mdi-loading mdi-spin' : 'mdi-file-excel-outline'"></i>
          {{ exporting ? 'Exporting Excel...' : 'Export Excel' }}
        </button>
      </div>
    </div>

    <!-- Loading -->
    <div v-if="pending" class="text-center py-10 text-gray-500">
      <i class="mdi mdi-loading mdi-spin text-3xl"></i>
      <p class="mt-2">Loading report...</p>
    </div>

    <!-- Error -->
    <div v-else-if="error" class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg">
      Failed to load report. Please try again.
    </div>

    <!-- Table -->
    <div v-else class="bg-white rounded-lg shadow overflow-x-auto">
      <table class="w-full text-sm text-left min-w-[1000px]">
        <thead class="bg-gray-50 text-gray-600 uppercase">
          <tr>
            <th class="px-4 py-3 sticky left-0 bg-gray-50">Category</th>
            <th v-for="month in months" :key="month" class="px-4 py-3 text-right whitespace-nowrap">
              {{ formatMonthLabel(month) }}
            </th>
          </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
          <!-- INCOME section -->
          <tr class="bg-green-50">
            <td colspan="13" class="px-4 py-2 font-semibold text-green-700">INCOME</td>
          </tr>
          <tr v-for="row in report?.income" :key="row.category" class="hover:bg-gray-50">
            <td class="px-4 py-2 sticky left-0 bg-white">{{ row.category }}</td>
            <td v-for="month in months" :key="month" class="px-4 py-2 text-right text-gray-600">
              {{ formatAmount(row.amounts[month]) }}
            </td>
          </tr>
          <tr class="font-semibold border-t-2 border-green-200">
            <td class="px-4 py-2 sticky left-0 bg-white">Total Income</td>
            <td v-for="month in months" :key="month" class="px-4 py-2 text-right text-green-700">
              {{ formatAmount(report?.total_income[month]) }}
            </td>
          </tr>

          <!-- EXPENSE section -->
          <tr class="bg-red-50">
            <td colspan="13" class="px-4 py-2 font-semibold text-red-700">EXPENSE</td>
          </tr>
          <tr v-for="row in report?.expense" :key="row.category" class="hover:bg-gray-50">
            <td class="px-4 py-2 sticky left-0 bg-white">{{ row.category }}</td>
            <td v-for="month in months" :key="month" class="px-4 py-2 text-right text-gray-600">
              {{ formatAmount(row.amounts[month]) }}
            </td>
          </tr>
          <tr class="font-semibold border-t-2 border-red-200">
            <td class="px-4 py-2 sticky left-0 bg-white">Total Expense</td>
            <td v-for="month in months" :key="month" class="px-4 py-2 text-right text-red-700">
              {{ formatAmount(report?.total_expense[month]) }}
            </td>
          </tr>

          <!-- NET INCOME -->
          <tr class="font-bold border-t-2 border-gray-300 bg-gray-50">
            <td class="px-4 py-2 sticky left-0 bg-gray-50">Net Income</td>
            <td
              v-for="month in months"
              :key="month"
              class="px-4 py-2 text-right"
              :class="(report?.net_income[month] ?? 0) >= 0 ? 'text-green-700' : 'text-red-700'"
            >
              {{ formatAmount(report?.net_income[month]) }}
            </td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref, computed, watch } from 'vue'

interface CategoryRow {
  category: string
  amounts: Record<string, number>
}

interface ReportData {
  year: number
  income: CategoryRow[]
  expense: CategoryRow[]
  total_income: Record<string, number>
  total_expense: Record<string, number>
  net_income: Record<string, number>
}

const config = useRuntimeConfig()

const currentYear = new Date().getFullYear()
const yearOptions = Array.from({ length: 6 }, (_, i) => currentYear - i)
const selectedYear = ref(currentYear)
const { data, pending, error, refresh } = await useFetch<{ data: ReportData }>(
  () => `${config.public.apiBase}/profit-loss-reports?year=${selectedYear.value}`,
  {
    headers: { Accept: 'application/json' },
    watch: [selectedYear],
  }
)

const report = computed(() => data.value?.data)

const months = computed(() => {
  const list: string[] = []
  for (let m = 1; m <= 12; m++) {
    list.push(`${selectedYear.value}-${String(m).padStart(2, '0')}`)
  }
  return list
})

const formatMonthLabel = (month: string) => {
  const [year, m] = month.split('-')
  const date = new Date(Number(year), Number(m) - 1)
  return date.toLocaleDateString('en-US', { month: 'short', year: 'numeric' })
}

const formatAmount = (value: number | undefined) => {
  if (!value) return '-'
  return new Intl.NumberFormat('id-ID').format(value)
}

// Export Excel 
const exporting = ref(false)

const exportExcel = async () => {
  exporting.value = true
  try {
    const response = await fetch(
      `${config.public.apiBase}/profit-loss-reports/export?year=${selectedYear.value}`
    )

    if (!response.ok) throw new Error('Export failed')

    const blob = await response.blob()
    const url = window.URL.createObjectURL(blob)
    const link = document.createElement('a')
    link.href = url
    link.download = `profit-loss-report-${selectedYear.value}.xlsx`
    document.body.appendChild(link)
    link.click()
    link.remove()
    window.URL.revokeObjectURL(url)
  } catch (err) {
    alert('Failed to export report. Please try again.')
  } finally {
    exporting.value = false
  }
}
</script>