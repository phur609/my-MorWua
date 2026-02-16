<template>
  <div class="space-y-8 animate-fade-in-up font-sans max-w-5xl mx-auto">
    
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 pb-4 border-b border-gray-200">
      <div>
        <h2 class="text-2xl sm:text-3xl font-bold text-gray-900">
          🏡 {{ authStore.user?.owner?.farm_name || 'ฟาร์มของคุณ' }}
        </h2>
        <p class="text-gray-500 mt-1 flex items-center gap-1.5 text-sm sm:text-base">
          <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
          {{ authStore.user?.owner?.address || 'ยังไม่ได้ระบุที่อยู่' }}
        </p>
      </div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
      <button @click="router.push('/animals')" class="bg-white p-6 rounded-2xl shadow-sm border border-gray-200 hover:border-green-500 hover:shadow-md transition text-left flex items-center gap-5 group">
        <div class="w-16 h-16 bg-green-50 rounded-2xl flex items-center justify-center text-3xl group-hover:scale-110 transition">🐄</div>
        <div>
          <h3 class="text-xl font-bold text-gray-800 group-hover:text-green-600 transition">ทะเบียนสัตว์ในฟาร์ม</h3>
          <p class="text-gray-500 text-sm mt-1">จัดการข้อมูลวัว-ควาย</p>
        </div>
      </button>

      <button @click="router.push('/history')" class="bg-white p-6 rounded-2xl shadow-sm border border-gray-200 hover:border-blue-500 hover:shadow-md transition text-left flex items-center gap-5 group">
        <div class="w-16 h-16 bg-blue-50 rounded-2xl flex items-center justify-center text-3xl group-hover:scale-110 transition">📋</div>
        <div>
          <h3 class="text-xl font-bold text-gray-800 group-hover:text-blue-600 transition">ประวัติการรักษา</h3>
          <p class="text-gray-500 text-sm mt-1">ดูประวัติย้อนหลังทั้งหมด</p>
        </div>
      </button>
    </div>

    <button @click="router.push('/report-sick')" class="w-full bg-red-50 p-6 rounded-2xl border-2 border-red-200 hover:bg-red-600 hover:border-red-600 hover:text-white transition flex flex-col sm:flex-row items-center justify-center gap-4 group text-red-600 shadow-sm cursor-pointer">
      <div class="bg-white text-red-600 rounded-full p-3 shadow-sm group-hover:scale-110 transition">
        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
      </div>
      <div class="text-center sm:text-left">
        <h3 class="text-2xl font-bold">แจ้งสัตว์ป่วย</h3>
        <p class="text-sm font-medium opacity-80 mt-1">คลิกที่นี่เพื่อส่งข้อมูลให้สัตวแพทย์</p>
      </div>
    </button>

    <div class="mt-8">
      <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center gap-2">
        <span class="text-xl">⏳</span> สถานะการแจ้งป่วยล่าสุด
      </h3>

      <div v-if="caseStore.loading && activeCases.length === 0" class="text-center py-8">
        <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-green-500 mx-auto"></div>
      </div>

      <div v-else-if="activeCases.length === 0" class="bg-gray-50 rounded-2xl p-8 text-center border border-gray-200">
        <span class="text-3xl text-gray-400 mb-2 block">✨</span>
        <h4 class="text-lg font-bold text-gray-600">ไม่มีสัตว์ป่วยในขณะนี้</h4>
        <p class="text-gray-500 text-sm mt-1">สัตว์ทุกตัวสุขภาพแข็งแรงดีครับ</p>
      </div>

      <div v-else class="space-y-4">
        <div v-for="c in activeCases" :key="c.id" class="bg-white flex flex-col md:flex-row justify-between md:items-center gap-4 p-5 rounded-2xl border border-gray-200 shadow-sm">
          
          <div class="flex items-center gap-4">
            <div class="w-16 h-16 bg-gray-100 rounded-xl overflow-hidden flex-shrink-0">
              <img v-if="c.image_urls && c.image_urls.length > 0" :src="c.image_urls[0]" class="w-full h-full object-cover">
              <img v-else-if="c.image_url" :src="c.image_url" class="w-full h-full object-cover">
              <div v-else class="w-full h-full flex items-center justify-center text-2xl text-gray-300">🐮</div>
            </div>
            <div>
              <h4 class="font-bold text-gray-900 text-lg">No. {{ c.animal?.code }} <span v-if="c.animal?.name" class="text-sm text-gray-500 font-normal">({{ c.animal.name }})</span></h4>
              <p class="text-sm text-gray-600 mt-1">อาการ: {{ c.symptoms }}</p>
            </div>
          </div>
          
          <div class="flex flex-col items-start md:items-end gap-2">
            <span v-if="c.status === 'pending'" class="bg-orange-100 text-orange-700 px-3 py-1.5 rounded-lg text-sm font-bold flex items-center gap-2">
              <svg class="w-4 h-4 animate-spin-slow" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
              รอหมอตอบรับ
            </span>
            <span v-else-if="c.status === 'in_progress'" class="bg-blue-100 text-blue-700 px-3 py-1.5 rounded-lg text-sm font-bold flex items-center gap-2">
              <span class="flex h-3 w-3 relative">
                <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-blue-400 opacity-75"></span>
                <span class="relative inline-flex rounded-full h-3 w-3 bg-blue-500"></span>
              </span>
              หมอกำลังไปรักษา
            </span>

            <div v-if="c.status === 'in_progress'" class="text-sm">
              <span class="font-medium text-gray-600">โดย: {{ c.veterinarian?.user?.name || 'สัตวแพทย์' }}</span>
              <a v-if="c.veterinarian?.user?.phone" :href="`tel:${c.veterinarian.user.phone}`" class="ml-2 text-green-600 font-bold hover:underline">
                📞 โทร
              </a>
            </div>
          </div>

        </div>
      </div>
    </div>

  </div>
</template>

<script setup>
import { computed, onMounted, onUnmounted } from 'vue'
import { useRouter } from 'vue-router'
import { useAuthStore } from '../../stores/auth'
import { useCaseStore } from '../../stores/case'

const router = useRouter()
const authStore = useAuthStore()
const caseStore = useCaseStore()

let refreshTimer = null

// กรองเคสที่ยังไม่เสร็จ
const activeCases = computed(() => {
  if (!caseStore.cases) return []
  return caseStore.cases.filter(c => c.status === 'pending' || c.status === 'in_progress')
})

onMounted(() => {
  caseStore.fetchMyCases()
  // อัปเดตข้อมูลทุก 10 วินาทีเงียบๆ
  refreshTimer = setInterval(() => {
    caseStore.fetchMyCases()
  }, 10000)
})

onUnmounted(() => {
  if (refreshTimer) clearInterval(refreshTimer)
})
</script>

<style scoped>
.animate-fade-in-up { animation: fadeInUp 0.4s ease-out; }
@keyframes fadeInUp { from { opacity: 0; transform: translateY(15px); } to { opacity: 1; transform: translateY(0); } }

.animate-spin-slow {
  animation: spin 3s linear infinite;
}
</style>