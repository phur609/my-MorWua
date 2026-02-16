<template>
  <div class="min-h-screen bg-gray-50 pb-20 font-sans">
    
    <header class="bg-blue-800 shadow-lg text-white sticky top-0 z-40">
      <div class="max-w-7xl mx-auto py-4 px-4 flex justify-between items-center">
        <div class="flex items-center gap-3">
          <button @click="$router.push('/dashboard')" class="hover:bg-blue-900 p-2 rounded-full transition">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
          </button>
          <h1 class="text-xl font-bold flex items-center gap-2">🐄 ทะเบียนสัตว์ทั้งหมดในระบบ</h1>
        </div>
      </div>
    </header>

    <main class="max-w-7xl mx-auto py-8 px-4">
      
      <div class="bg-white p-4 rounded-2xl shadow-sm border border-gray-200 mb-6 flex flex-col md:flex-row gap-4 items-center justify-between">
        <div class="relative w-full md:w-1/2">
          <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
            <svg class="h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" /></svg>
          </div>
          <input v-model="searchQuery" type="text" placeholder="ค้นหา รหัสสัตว์, ชื่อฟาร์ม, หรือเจ้าของ..." class="pl-10 block w-full rounded-xl border-gray-300 bg-gray-50 p-2.5 focus:ring-blue-500 focus:border-blue-500 transition shadow-inner">
        </div>

        <div class="w-full md:w-1/3 flex items-center gap-2">
          <label class="text-sm font-bold text-gray-700 whitespace-nowrap">📌 กรองชนิด:</label>
          <select v-model="filterType" class="block w-full rounded-xl border-gray-300 bg-gray-50 p-2.5 focus:ring-blue-500 transition shadow-inner">
            <option value="">-- ทั้งหมด --</option>
            <option value="cow">🐄 วัว</option>
            <option value="buffalo">🐃 กระบือ</option>
          </select>
        </div>
      </div>

      <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">
        <div v-if="adminStore.loadingAnimals" class="text-center py-20">
          <div class="animate-spin rounded-full h-10 w-10 border-b-2 border-blue-600 mx-auto"></div>
        </div>

        <div v-else class="overflow-x-auto">
          <table class="w-full text-left border-collapse">
            <thead>
              <tr class="bg-gray-100 text-gray-700 text-sm uppercase tracking-wider">
                <th class="p-4 font-bold border-b text-center">รูป</th>
                <th class="p-4 font-bold border-b">ข้อมูลสัตว์</th>
                <th class="p-4 font-bold border-b text-center">สถานะ</th>
                <th class="p-4 font-bold border-b">เจ้าของ / ฟาร์ม</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
              <tr v-if="filteredAnimals.length === 0">
                <td colspan="4" class="p-10 text-center text-gray-500">ไม่พบข้อมูลสัตว์ที่ค้นหา</td>
              </tr>
              <tr v-for="animal in filteredAnimals" :key="animal.id" class="hover:bg-blue-50 transition">
                <td class="p-4">
                  <div class="w-16 h-16 rounded-xl overflow-hidden border border-gray-200 mx-auto bg-gray-50">
                    <img v-if="animal.image_url" :src="animal.image_url" class="w-full h-full object-cover">
                    <div v-else class="w-full h-full flex items-center justify-center text-gray-400 text-2xl">🐮</div>
                  </div>
                </td>
                <td class="p-4">
                  <div class="font-bold text-gray-900 text-lg">{{ animal.code }}</div>
                  <div class="text-sm text-gray-500 flex gap-2 mt-1">
                    <span class="bg-gray-100 px-2 py-0.5 rounded font-medium">{{ animal.type === 'cow' ? '🐄 วัว' : '🐃 กระบือ' }}</span>
                    <span>{{ animal.gender === 'male' ? '♂️' : '♀️' }} {{ animal.breed || 'ไม่ระบุสายพันธุ์' }}</span>
                  </div>
                </td>
                <td class="p-4 text-center">
                  <span v-if="animal.status === 'healthy'" class="px-3 py-1 bg-green-100 text-green-800 rounded-full text-sm font-bold border border-green-200">🟢 ปกติ</span>
                  <span v-if="animal.status === 'sick'" class="px-3 py-1 bg-red-100 text-red-800 rounded-full text-sm font-bold border border-red-200 animate-pulse">🚨 ป่วย</span>
                </td>
                <td class="p-4">
                  <div class="font-bold text-gray-900">{{ animal.owner?.farm_name || 'ไม่ระบุชื่อฟาร์ม' }}</div>
                  <div class="text-sm text-gray-500 flex items-center gap-1 mt-1">👤 {{ animal.owner?.user?.name || '-' }}</div>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>

    </main>
  </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue'
import { useAdminStore } from '../stores/admin'

const adminStore = useAdminStore()
const searchQuery = ref('')
const filterType = ref('')

onMounted(() => {
  adminStore.fetchAllAnimals()
})

const filteredAnimals = computed(() => {
  if (!adminStore.allAnimals) return []
  return adminStore.allAnimals.filter(a => {
    const q = searchQuery.value.toLowerCase()
    const matchSearch = 
      (a.code || '').toLowerCase().includes(q) ||
      (a.owner?.farm_name || '').toLowerCase().includes(q) ||
      (a.owner?.user?.name || '').toLowerCase().includes(q)
    
    const matchType = filterType.value === '' || a.type === filterType.value
    return matchSearch && matchType
  })
})
</script>