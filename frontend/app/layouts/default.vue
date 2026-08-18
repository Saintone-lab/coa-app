<template>
    <div class="flex h-screen bg-gray-100">

        <Sidebar />
        <div class="flex-1 flex flex-col overflow-hidden">
            <Navbar />
            <main class="flex-1 overflow-y-auto p-6">
                <slot />
            </main>
        </div>
    </div>
</template>

<script setup lang="ts">
import Navbar from '~/components/Navbar.vue';
import Sidebar from '~/components/Sidebar.vue';

</script>