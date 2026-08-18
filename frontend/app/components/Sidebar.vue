<template>
    <aside class="bg-gray-900 text-gray-100 flex-shrink-0 transition-all duration-300 overflow-y-auto overflow-x-hidden fixed inset-y-0 left-0 z-40
            md:static md:z-auto"
        :class="[sidebarOpen ? 'translate-x-0 w-64' : '-translate-x-full w-64', 'md:translate-x-0', sidebarOpen ? 'md:w-64' : 'md:w-20']">
        <div class="flex items-center gap-2 px-4 py-5 border-b border-gray-800">
            <span v-if="sidebarOpen" class="font-semibold text-lg whitespace-nowrap">COA App</span>
        </div>

        <!-- Menu -->
        <nav class="mt-4 flex flex-col gap-1 px-2">
            <NuxtLink v-for="item in menuItems" :key="item.path" :to="item.path"
                class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-colors" :class="isActive(item.path)
                    ? 'bg-blue-600 text-white'
                    : 'text-gray-300 hover:bg-gray-800 hover:text-white'">
                <i :class="[item.icon, 'text-xl flex-shrink-0']"></i>
                <span v-if="sidebarOpen" class="whitespace-nowrap">{{ item.label }}</span>
            </NuxtLink>
        </nav>
    </aside>
</template>

<script setup lang="ts">
import { useRoute } from 'vue-router'

const route = useRoute()
const sidebarOpen = useState('sidebarOpen', () => true)

const menuItems = [
    { label: 'Dashboard', path: '/', icon: "mdi mdi-view-dashboard" },
    { label: 'Categories', path: '/categories', icon: "mdi mdi-shape-plus" },
    { label: 'Chart of Accounts', path: '/accounts', icon: "mdi mdi-chart-box" },
    { label: 'Transactions', path: '/transactions', icon: "mdi mdi-cash" },
    { label: 'Profit/Loss Report', path: '/reports/profit-loss', icon: "mdi mdi-chart-line" },
]
const isActive = (path: string) => {
    if (path === '/') {
        return route.path === '/'
    }
    return route.path.startsWith(path)
}

const closeOnMobile = () => {
    if (window.innerWidth < 768) {
        sidebarOpen.value = false
    }
}
</script>
