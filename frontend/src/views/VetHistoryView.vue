<template>
  <div class="min-h-screen bg-gray-50 pb-20 font-sans">
    
    <Navbar />

    <main class="max-w-7xl mx-auto py-8 px-4">
      
      <div class="flex items-center gap-3 mb-6 bg-white p-4 rounded-xl shadow-sm border border-gray-200">
        <div class="bg-purple-100 p-2 rounded-lg text-purple-600 text-xl">📁</div>
        <h2 class="text-xl font-bold text-gray-800">ประวัติการรักษาของฉัน (My History)</h2>
      </div>

      <div v-if="caseStore.loading" class="text-center py-20">
        <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-purple-600 mx-auto"></div>
        <p class="mt-4 text-purple-600 font-medium">กำลังโหลดประวัติการรักษา...</p>
      </div>
      
      <div v-else>
        
        <div class="bg-white p-4 rounded-2xl shadow-sm border border-gray-200 mb-8 flex flex-col md:flex-row gap-4 items-center justify-between">
          <div class="relative w-full md:w-1/2">
            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
              <svg class="h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" /></svg>
            </div>
            <input v-model="searchQuery" type="text" placeholder="ค้นหา รหัสสัตว์, ชื่อฟาร์ม, หรืออาการ..." class="pl-10 block w-full rounded-xl border-gray-300 bg-gray-50 p-2.5 focus:ring-purple-500 focus:border-purple-500 transition shadow-inner">
          </div>

          <div class="w-full md:w-1/3 flex items-center gap-2">
            <label class="text-sm font-bold text-gray-700 whitespace-nowrap">📌 กรองโรค:</label>
            <select v-model="filterDiagnosis" class="block w-full rounded-xl border-gray-300 bg-gray-50 p-2.5 focus:ring-purple-500 focus:border-purple-500 transition shadow-inner">
              <option value="">-- ดูทุกโรค (All) --</option>
              <option v-for="disease in uniqueDiseases" :key="disease" :value="disease">{{ disease }}</option>
            </select>
          </div>
        </div>

        <div v-if="filteredHistory.length === 0" class="text-center py-24 bg-white rounded-2xl shadow-sm border border-gray-200">
          <span class="text-6xl">📭</span>
          <h3 class="mt-6 text-xl font-bold text-gray-800">ไม่พบประวัติการรักษา</h3>
          <p class="text-gray-500 mt-2">ลองเปลี่ยนคำค้นหา หรือเลือกดูโรคอื่นๆ ดูนะครับ</p>
          <button v-if="searchQuery || filterDiagnosis" @click="searchQuery = ''; filterDiagnosis = ''" class="mt-4 text-purple-600 font-bold hover:underline">
            ล้างการค้นหาทั้งหมด
          </button>
        </div>
        
        <div v-else class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">
          <div v-for="c in filteredHistory" :key="c.id" class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden hover:shadow-lg hover:border-purple-300 transition duration-300 flex flex-col h-full">
              
             <div class="p-5 border-b border-gray-100 bg-gray-50/50">
               <div class="flex justify-between items-start mb-3">
                 <h3 class="text-xl font-extrabold text-gray-900 flex items-center gap-2">
                   <span class="text-2xl">{{ c.animal?.type === 'cow' ? '🐄' : '🐃' }}</span>
                   No. {{ c.animal?.code }}
                 </h3>
                 <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-xs font-bold shadow-sm border border-green-200 flex items-center gap-1">
                   ✓ เสร็จสิ้น
                 </span>
               </div>
               
               <div class="space-y-1">
                 <p class="text-sm text-gray-700 font-bold flex items-center gap-2">
                   <span class="text-purple-500">📍</span> {{ c.owner?.farm_name || 'ไม่ระบุชื่อฟาร์ม' }}
                 </p>
                 <p class="text-sm text-gray-500 flex items-start gap-2 leading-tight">
                   <span class="text-gray-400 mt-0.5">🏡</span> <span>{{ c.owner?.address || 'ไม่ได้ระบุที่อยู่' }}</span>
                 </p>
               </div>
             </div>

             <div class="px-5 pt-4 pb-1 border-b border-gray-100 bg-white min-h-[120px]">
               <div v-if="c.image_urls && c.image_urls.length > 0">
                 <p class="text-xs font-bold text-gray-500 mb-2 flex items-center gap-1">📸 รูปถ่ายอาการป่วย ({{ c.image_urls.length }} รูป)</p>
                 <div class="flex gap-2 overflow-x-auto pb-3 snap-x">
                   <a v-for="(img, idx) in c.image_urls" :key="idx" :href="img" target="_blank" class="block flex-shrink-0 snap-start relative group">
                     <img :src="img" class="h-20 w-20 object-cover rounded-lg border border-gray-200 shadow-sm group-hover:opacity-80 transition">
                   </a>
                 </div>
               </div>
               <div v-else-if="c.image_url">
                 <p class="text-xs font-bold text-gray-500 mb-2 flex items-center gap-1">📸 รูปถ่ายอาการป่วย</p>
                 <a :href="c.image_url" target="_blank" class="block relative group w-20 h-20">
                   <img :src="c.image_url" class="h-full w-full object-cover rounded-lg border border-gray-200 shadow-sm group-hover:opacity-80 transition">
                 </a>
               </div>
               <div v-else class="flex flex-col items-center justify-center h-20 bg-gray-50 rounded-lg border border-dashed border-gray-200">
                 <span class="text-gray-400 text-xs font-bold">ไม่มีรูปภาพ</span>
               </div>
             </div>
             
             <div class="p-5 flex-1 flex flex-col gap-3">
               
               <div class="bg-red-50/50 rounded-xl p-3.5 border border-red-100">
                 <span class="text-xs font-bold text-red-600 block mb-1">🚨 อาการเบื้องต้น</span>
                 <p class="text-gray-800 text-sm leading-relaxed">{{ c.symptoms }}</p>
               </div>

               <div class="bg-purple-50 rounded-xl p-3.5 border border-purple-200 shadow-inner">
                 <span class="text-xs font-bold text-purple-700 block mb-1">🩺 การวินิจฉัยโรค</span>
                 <p class="font-bold text-purple-900 text-base">{{ c.treatment?.diagnosis || '-' }}</p>
               </div>

               <div class="grid grid-cols-2 gap-3 mt-1">
                 <div class="bg-blue-50/50 rounded-xl p-3 border border-blue-100 flex flex-col">
                   <span class="text-xs font-bold text-blue-600 block mb-1">💉 วิธีรักษา</span>
                   <p class="text-gray-800 text-sm">{{ c.treatment?.treatment_details || '-' }}</p>
                 </div>
                 <div class="bg-teal-50/50 rounded-xl p-3 border border-teal-100 flex flex-col">
                   <span class="text-xs font-bold text-teal-600 block mb-1">💊 ยาที่ใช้</span>
                   <p class="text-gray-800 text-sm">{{ c.treatment?.medicine || 'ไม่ได้ระบุ' }}</p>
                 </div>
               </div>

             </div>

             <div class="px-5 py-4 bg-gray-50 border-t border-gray-100 flex justify-between items-center mt-auto">
               <div>
                 <span class="text-xs text-gray-500 font-bold uppercase tracking-wider block mb-0.5">💰 ค่ารักษา</span>
                 <span class="font-extrabold text-gray-900 text-lg">{{ c.treatment?.price ? c.treatment.price + ' ฿' : '-' }}</span>
               </div>
               <div class="text-right">
                 <span class="text-xs text-gray-500 font-bold uppercase tracking-wider block mb-0.5">📅 วันที่รักษา</span>
                 <span class="font-bold text-gray-800">{{ formatDate(c.treatment?.created_at) }}</span>
               </div>
             </div>

          </div>
        </div>
      </div>
      
    </main>
  </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue'
import Navbar from '../components/Navbar.vue' // ✅ Import Navbar เข้ามาใช้งาน
import { useCaseStore } from '../stores/case'

const caseStore = useCaseStore()
const searchQuery = ref('')
const filterDiagnosis = ref('')

onMounted(() => {
  caseStore.fetchVetHistory()
})

const formatDate = (dateString) => {
  if (!dateString) return '-'
  return new Date(dateString).toLocaleDateString('th-TH', { year: 'numeric', month: 'short', day: 'numeric' })
}

const uniqueDiseases = computed(() => {
  if (!caseStore.vetHistory) return []
  const diseases = caseStore.vetHistory.map(c => c.treatment?.diagnosis).filter(Boolean)
  return [...new Set(diseases)]
})

const filteredHistory = computed(() => {
  if (!caseStore.vetHistory) return []
  
  return caseStore.vetHistory.filter(c => {
    const query = searchQuery.value.toLowerCase()
    const matchSearch = 
      (c.animal?.code || '').toLowerCase().includes(query) ||
      (c.owner?.farm_name || '').toLowerCase().includes(query) ||
      (c.symptoms || '').toLowerCase().includes(query)

    const matchFilter = filterDiagnosis.value === '' || c.treatment?.diagnosis === filterDiagnosis.value

    return matchSearch && matchFilter
  })
})
</script>