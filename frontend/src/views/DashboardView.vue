<template>
  <div class="min-h-screen bg-gray-50 font-sans pb-20">
    
    <Navbar />

    <main class="max-w-7xl mx-auto py-8 px-4 sm:px-6 lg:px-8">
      
      <div v-if="authStore.loading" class="text-center py-20">
        <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-indigo-600 mx-auto"></div>
        <p class="mt-4 text-indigo-600 font-bold">กำลังตรวจสอบข้อมูล...</p>
      </div>

      <template v-else>
        <AdminDashboard v-if="authStore.isAdmin" />
        <OwnerDashboard v-else-if="authStore.isOwner" />
        <VetDashboard v-else-if="authStore.isVet" />
      </template>

    </main>

  </div>
</template>

<script setup>
import { onMounted } from 'vue'
import { useAuthStore } from '../stores/auth'
import Navbar from '../components/Navbar.vue'

// Import ส่วนประกอบที่เราแยกไว้
import AdminDashboard from '../components/dashboard/AdminDashboard.vue'
import OwnerDashboard from '../components/dashboard/OwnerDashboard.vue'
import VetDashboard from '../components/dashboard/VetDashboard.vue'

const authStore = useAuthStore()

onMounted(async () => {
  await authStore.fetchUser() // โหลดข้อมูลเพื่อให้รู้ว่าเป็นใคร (Role อะไร)
})
</script>