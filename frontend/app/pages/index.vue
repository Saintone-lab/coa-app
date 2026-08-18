<template>
  <div>
    <h2 class="text-xl font-bold text-gray-800 mb-6">Dashboard</h2>

    <!-- Lodaing -->
    <div v-if="pending" class="text-center py-10 text-gray-500">
      <i class="mdi mdi-loading mdi-spin text-3xl"></i>
      <p class="mt-2">Loading dashboard</p>
    </div>

    <!-- Error -->
    <div v-else-if="error" class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg">
      Failed to load dashboard data.
    </div>

    <div v-else-if="summary">
      <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-8">
        <div class="bg-white rounded-lg shadow p-5">
          <p class="text-sm text-gray-500 mb-1">Income {{ summary.this_month.month }}</p>
          <p class="text-2xl font-bold text-green-600">{{ formatCurrency(summary.this_month.income) }}</p>
        </div>
        <div class="bg-white rounded-lg shadow p-5">
          <p class="text-sm text-gray-500 mb-1">Expense {{ summary.this_month.month }}</p>
          <p class="text-2xl font-bold text-red-600">{{ formatCurrency(summary.this_month.expense) }}</p>
        </div>
        <div class="bg-white rounded-lg shadow p-5">
          <p class="text-sm text-gray-500 mb-1">Net Income {{ summary.this_month.month }}</p>
          <p
            class="text-2xl font-bold"
            :class="summary.this_month.net >= 0 ? 'text-green-600' : 'text-red-600'"
          >
            {{ formatCurrency(summary.this_month.net) }}
          </p>
        </div>
      </div>

      <div class="bg-white rounded-lg shadow p-6">
        <h3 class="text-sm font-semibold text-gray-700 mb-4">
          Income vs Expense {{ summary.this_year.year }}
        </h3>
        <div class="h-80">
          <Bar :data="chartData" :options="chartOptions" />
        </div>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { computed } from 'vue'
import { Bar } from 'vue-chartjs'
import {
  Chart as ChartJS,
  Title,
  Tooltip,
  Legend,
  BarElement,
  CategoryScale,
  LinearScale,
} from 'chart.js'
import type { ChartOptions } from 'chart.js'

ChartJS.register(Title, Tooltip, Legend, BarElement, CategoryScale, LinearScale)

interface Summary {
  this_month: {
    month: string
    income: number
    expense: number
    net: number
  }
  this_year: {
    year: number
    labels: string[]
    income: number[]
    expense: number[]
  }
}

const config = useRuntimeConfig()

const { data, pending, error } = await useFetch<{ data: Summary }>(
  `${config.public.apiBase}/dashboard`,
  { headers: { Accept: 'application/json' } }
)

const summary = computed(() => data.value?.data)

const chartData = computed(() => ({
  labels: summary.value?.this_year.labels ?? [],
  datasets: [
    {
      label: 'Income',
      backgroundColor: '#1ccf00',
      data: summary.value?.this_year.income ?? [],
      borderRadius: 4,
    },
    {
      label: 'Expense',
      backgroundColor: '#e8021d',
      data: summary.value?.this_year.expense ?? [],
      borderRadius: 4,
    },
  ],
}))

const chartOptions: ChartOptions<'bar'> = {
  responsive: true,
  maintainAspectRatio: false,
  plugins: {
    legend: { position: 'bottom' },
  },
  scales: {
    y: {
      beginAtZero: true,
      ticks: {
        callback: (tickValue) => new Intl.NumberFormat('id-ID').format(Number(tickValue)),
      },
    },
  },
}

const formatCurrency = (value: number) => {
  return new Intl.NumberFormat('id-ID', {
    style: 'currency',
    currency: 'IDR',
    minimumFractionDigits: 0,
  }).format(value)
}
</script>