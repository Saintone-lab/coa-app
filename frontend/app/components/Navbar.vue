<template>
        <header class="bg-white z-50 border-b border-gray-200 h-16 flex items-center justify-between px-6 flex-shrink-0">
            <div class="flex items-center gap-4">
                <button @click="toggleSidebar" class="p-2 rounded-lg hover:bg-gray-100 text-gray-600">
                    <i class="mdi mdi-menu text-2xl"></i>
                </button>

                <h1 class="text-lg font-semibold text-gray-800">{{ pageTitle }}</h1>
            </div>

            <div class="flex items-center gap-3">
                <div
                    class="w-9 h-9 rounded-full bg-blue-100 flex items-center justify-center text-blue-600 font-semibold text-sm">
                    A
                </div>
                <span class="text-sm font-medium text-gray-700 hidden sm:block">Admin</span>
            </div>
        </header>

</template>

<script setup lang="ts">

import {computed} from 'vue'
import { useRoute } from 'vue-router'

const route = useRoute()
const sidebarOpen = useState('sidebarOpen', () => true)
const toggleSidebar = () => {
  console.log('Sebelum toggle:', sidebarOpen.value)
  sidebarOpen.value = !sidebarOpen.value
  console.log('Sesudah toggle:', sidebarOpen.value)
}

const menuItems = [
    { label: 'Categories', path: '/categories', icon: "mdi mdi-shape-plus" },
    { label: 'Chart of Accounts', path: '/accounts', icon: "mdi mdi-chart-box" },
    { label: 'Transactions', path: '/transactions', icon: "mdi mdi-cash" },
    { label: 'Profit Loss Report', path: '/reports/profit-loss', icon: "mdi mdi-chart-line" },
]

const isActive = (path: string) => route.path.startsWith(path)

const pageTitle = computed(() => {
    const active = menuItems.find(item => isActive(item.path))
    return active ? active.label : 'Dashboard'
})
</script>