<template>
  <div class="min-h-screen bg-gray-50 pb-20 font-sans">
    
    <Navbar />

    <main class="max-w-4xl mx-auto py-8 px-4 sm:px-6">
      
      <div class="mb-8 text-center sm:text-left">
        <h2 class="text-3xl font-black text-gray-900 flex items-center justify-center sm:justify-start gap-3">
          <span class="bg-emerald-100 text-emerald-600 p-3 rounded-2xl shadow-sm">📋</span>
          ติดตามสถานะการรักษา
        </h2>
        <p class="text-gray-600 font-medium mt-2">ตรวจสอบสถานะเคสปัจจุบัน และประวัติการรักษาย้อนหลัง</p>
      </div>

      <div class="flex bg-gray-200/70 p-1.5 rounded-2xl mb-8 shadow-inner overflow-x-auto hide-scrollbar">
        <button @click="activeTab = 'pending'" 
                class="flex-1 min-w-[120px] py-3.5 rounded-xl font-bold transition-all duration-300 flex items-center justify-center gap-2 text-sm sm:text-base"
                :class="activeTab === 'pending' ? 'bg-white shadow-md text-orange-600' : 'text-gray-600 hover:text-gray-900'">
          ⏳ รอหมอรับเคส
          <span v-if="pendingCases.length > 0" class="bg-orange-500 text-white text-xs px-2 py-0.5 rounded-full">{{ pendingCases.length }}</span>
        </button>

        <button @click="activeTab = 'in_progress'" 
                class="flex-1 min-w-[120px] py-3.5 rounded-xl font-bold transition-all duration-300 flex items-center justify-center gap-2 text-sm sm:text-base"
                :class="activeTab === 'in_progress' ? 'bg-white shadow-md text-blue-700' : 'text-gray-600 hover:text-gray-900'">
          🚙 กำลังรักษา
          <span v-if="inProgressCases.length > 0" class="bg-blue-600 text-white text-xs px-2 py-0.5 rounded-full">{{ inProgressCases.length }}</span>
        </button>

        <button @click="activeTab = 'history'" 
                class="flex-1 min-w-[120px] py-3.5 rounded-xl font-bold transition-all duration-300 flex items-center justify-center gap-2 text-sm sm:text-base"
                :class="activeTab === 'history' ? 'bg-emerald-600 shadow-md text-white' : 'text-gray-600 hover:text-gray-900'">
          📁 ประวัติที่ผ่านมา
        </button>
      </div>

      <div v-if="caseStore.loading" class="text-center py-20">
        <div class="animate-spin rounded-full h-12 w-12 border-b-4 border-emerald-600 mx-auto"></div>
      </div>

      <div v-else class="space-y-6">
        
        <div v-if="activeTab === 'pending'" class="animate-fade-in space-y-6">
          <div v-if="pendingCases.length === 0" class="text-center py-20 bg-white rounded-3xl shadow-sm border border-gray-200">
            <span class="text-6xl mb-4 block opacity-50">✨</span>
            <h3 class="text-xl font-bold text-gray-800">ไม่มีเคสที่รอหมอตอบรับ</h3>
            <p class="text-gray-600 mt-2">ทุกเคสได้รับการดูแลแล้วครับ</p>
          </div>

          <div v-for="c in pendingCases" :key="c.id" class="bg-white rounded-3xl shadow-sm border border-gray-200 overflow-hidden">
            <div class="p-5 border-b border-gray-100 bg-orange-50/50 flex justify-between items-center">
              <div>
                <span class="text-sm font-bold text-gray-500">แจ้งเมื่อ: {{ formatDate(c.created_at) }}</span>
                <h4 class="font-black text-gray-900 text-xl mt-1">โค/กระบือ No. {{ c.animal?.code }}</h4>
              </div>
              <span class="bg-orange-100 text-orange-700 px-4 py-2 rounded-xl text-sm font-bold flex items-center gap-2 border border-orange-200">
                <svg class="w-4 h-4 animate-spin-slow" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                รอหมอตอบรับ
              </span>
            </div>
            
            <div class="p-6 flex flex-col sm:flex-row gap-6">
              <div class="w-24 h-24 bg-gray-100 rounded-2xl overflow-hidden flex-shrink-0 border border-gray-300">
                <img v-if="c.image_urls && c.image_urls.length > 0" :src="c.image_urls[0]" class="w-full h-full object-cover">
                <img v-else-if="c.image_url" :src="c.image_url" class="w-full h-full object-cover">
                <div v-else class="w-full h-full flex items-center justify-center text-4xl text-gray-300">🐮</div>
              </div>
              <div>
                <p class="text-sm font-bold text-gray-600 uppercase mb-1">อาการที่พบ</p>
                <p class="text-gray-900 font-semibold text-base">{{ c.symptoms }}</p>
              </div>
            </div>
          </div>
        </div>

        <div v-if="activeTab === 'in_progress'" class="animate-fade-in space-y-6">
          <div v-if="inProgressCases.length === 0" class="text-center py-20 bg-white rounded-3xl shadow-sm border border-gray-200">
            <span class="text-6xl mb-4 block opacity-50">🚙</span>
            <h3 class="text-xl font-bold text-gray-800">ไม่มีเคสที่กำลังรักษา</h3>
          </div>

          <div v-for="c in inProgressCases" :key="c.id" class="bg-white rounded-3xl shadow-sm border border-gray-200 overflow-hidden">
            <div class="p-5 border-b border-gray-100 bg-blue-50/50 flex justify-between items-center">
              <div>
                <span class="text-sm font-bold text-gray-500">แจ้งเมื่อ: {{ formatDate(c.created_at) }}</span>
                <h4 class="font-black text-gray-900 text-xl mt-1">โค/กระบือ No. {{ c.animal?.code }}</h4>
              </div>
              <span class="bg-blue-100 text-blue-700 px-4 py-2 rounded-xl text-sm font-bold flex items-center gap-2 border border-blue-200">
                <span class="flex h-3 w-3 relative"><span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-blue-400 opacity-75"></span><span class="relative inline-flex rounded-full h-3 w-3 bg-blue-500"></span></span>
                กำลังรักษา
              </span>
            </div>

            <div class="px-6 pt-6">
              <div class="bg-gray-50 rounded-2xl p-4 flex justify-between items-center border border-gray-200 shadow-sm">
                <div class="flex items-center gap-3">
                  <div class="w-10 h-10 bg-white rounded-full flex items-center justify-center text-blue-600 shadow text-lg border border-gray-100">👨‍⚕️</div>
                  <div>
                    <p class="text-xs text-gray-600 font-bold">สัตวแพทย์ผู้ดูแล</p>
                    <p class="font-extrabold text-gray-900 text-base">{{ c.veterinarian?.user?.name || 'กำลังตรวจสอบ...' }}</p>
                  </div>
                </div>
                <div class="text-sm text-gray-500 font-medium italic">รอสัตวแพทย์ติดต่อกลับ</div>
              </div>
            </div>
            
            <div class="p-6 flex flex-col sm:flex-row gap-6">
              <div class="w-20 h-20 sm:w-24 sm:h-24 bg-gray-100 rounded-2xl overflow-hidden flex-shrink-0 border border-gray-300">
                <img v-if="c.image_urls && c.image_urls.length > 0" :src="c.image_urls[0]" class="w-full h-full object-cover">
                <img v-else-if="c.image_url" :src="c.image_url" class="w-full h-full object-cover">
                <div v-else class="w-full h-full flex items-center justify-center text-4xl text-gray-300">🐮</div>
              </div>
              <div>
                <p class="text-sm font-bold text-gray-600 uppercase mb-1">อาการที่แจ้ง</p>
                <p class="text-gray-900 font-semibold text-base">{{ c.symptoms }}</p>
              </div>
            </div>
          </div>
        </div>

        <div v-if="activeTab === 'history'" class="animate-fade-in space-y-6">
          <div v-if="historyCases.length === 0" class="text-center py-20 bg-white rounded-3xl shadow-sm border border-gray-200">
            <span class="text-6xl mb-4 block opacity-50">📁</span>
            <h3 class="text-xl font-bold text-gray-800">ยังไม่มีประวัติการรักษาย้อนหลัง</h3>
          </div>

          <div v-for="c in historyCases" :key="c.id" class="bg-white rounded-3xl shadow-sm border border-gray-200 overflow-hidden relative">
            
            <div class="absolute left-0 top-0 bottom-0 w-2" :class="c.status === 'completed' ? 'bg-emerald-500' : 'bg-red-500'"></div>

            <div class="pl-6 p-5 border-b border-gray-100 flex justify-between items-center" :class="c.status === 'completed' ? 'bg-emerald-50/50' : 'bg-red-50/50'">
              <div class="flex items-center gap-4">
                 <div class="w-12 h-12 bg-white rounded-xl overflow-hidden flex-shrink-0 border border-gray-300 shadow-sm">
                  <img v-if="c.animal?.image_url" :src="c.animal.image_url" class="w-full h-full object-cover">
                  <div v-else class="w-full h-full flex items-center justify-center text-xl text-gray-300">🐮</div>
                </div>
                <div>
                  <h4 class="font-black text-gray-900 text-lg">No. {{ c.animal?.code }}</h4>
                  <span class="text-sm font-bold text-gray-600">{{ formatDate(c.created_at) }}</span>
                </div>
              </div>
              <div class="text-right">
                <span v-if="c.status === 'completed'" class="bg-emerald-100 text-emerald-800 border border-emerald-300 px-3 py-1.5 rounded-lg text-xs font-bold block mb-1">✅ รักษาเสร็จสิ้น</span>
                <span v-else class="bg-red-100 text-red-800 border border-red-300 px-3 py-1.5 rounded-lg text-xs font-bold block mb-1">❌ ยกเลิกเคส</span>
                <span class="text-xs font-bold text-gray-500">หมอ: <span class="text-gray-800">{{ c.veterinarian?.user?.name || '-' }}</span></span>
              </div>
            </div>

            <div class="pl-8 pr-6 pt-5 pb-2">
               <p class="text-sm font-extrabold text-gray-600 mb-1 border-l-4 border-gray-300 pl-2">อาการที่แจ้งเริ่มแรก:</p>
               <p class="text-base text-gray-900 font-semibold pl-3">{{ c.symptoms }}</p>
            </div>

            <div class="pl-8 pr-6 pb-6 pt-3">
              <div v-if="c.status === 'completed' && c.treatment" class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                
                <div class="bg-gray-50 rounded-2xl p-4 border border-gray-200 shadow-sm">
                  <p class="text-xs font-bold text-gray-500 uppercase mb-1 flex items-center gap-1">🩺 การวินิจฉัยโรค</p>
                  <p class="font-black text-emerald-700 text-lg">{{ c.treatment.diagnosis }}</p>
                </div>
                
                <div class="bg-gray-50 rounded-2xl p-4 border border-gray-200 shadow-sm">
                  <p class="text-xs font-bold text-gray-500 uppercase mb-1 flex items-center gap-1">💊 ยาและการรักษา</p>
                  <p class="font-extrabold text-gray-900 text-base">{{ c.treatment.treatment_details }}</p>
                  <p v-if="c.treatment.medicine" class="text-sm font-bold text-teal-700 mt-1">ยา: {{ c.treatment.medicine }}</p>
                </div>
                
                <div class="bg-gray-50 rounded-2xl p-4 border border-gray-200 shadow-sm">
                  <p class="text-xs font-bold text-gray-500 uppercase mb-1 flex items-center gap-1">📅 วันนัดหมายครั้งหน้า</p>
                  <p class="font-extrabold text-gray-900 text-base">{{ c.treatment.next_appointment ? formatDate(c.treatment.next_appointment) : 'ไม่มีการนัดหมาย' }}</p>
                </div>
                
                <div class="bg-gray-50 rounded-2xl p-4 border border-gray-200 shadow-sm">
                  <p class="text-xs font-bold text-gray-500 uppercase mb-1 flex items-center gap-1">💰 ค่ารักษา</p>
                  <p class="font-black text-gray-900 text-2xl">{{ c.treatment.price || '0' }} <span class="text-sm font-bold text-gray-600">บาท</span></p>
                </div>

                <div class="bg-blue-50 rounded-2xl p-4 border border-blue-200 shadow-sm sm:col-span-2 md:col-span-1">
                  <p class="text-xs font-bold text-blue-600 uppercase mb-1 flex items-center gap-1">📞 เบอร์โทรติดต่อสัตวแพทย์</p>
                  <div v-if="c.treatment.vet_phone">
                    <a :href="`tel:${c.treatment.vet_phone}`" class="font-black text-blue-700 text-xl hover:underline flex items-center gap-2">
                      {{ c.treatment.vet_phone }}
                    </a>
                  </div>
                  <p v-else class="text-sm font-bold text-gray-400 italic mt-1">ไม่ได้ระบุเบอร์โทร</p>
                </div>

              </div>
              
              <div v-else-if="c.status === 'cancelled'" class="mt-4 bg-red-50 p-4 rounded-xl border border-red-200 text-red-700 text-base font-bold text-center">
                เคสถูกยกเลิก ไม่มีการบันทึกผลการรักษา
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
import Navbar from '../components/Navbar.vue' 
import { useCaseStore } from '../stores/case'

const caseStore = useCaseStore()
const activeTab = ref('pending')

onMounted(() => {
  caseStore.fetchMyCases()
})

const pendingCases = computed(() => {
  return caseStore.cases.filter(c => c.status === 'pending')
})

const inProgressCases = computed(() => {
  return caseStore.cases.filter(c => c.status === 'in_progress')
})

const historyCases = computed(() => {
  return caseStore.cases.filter(c => c.status === 'completed' || c.status === 'cancelled')
})

const formatDate = (dateString) => {
  if (!dateString) return '-'
  return new Date(dateString).toLocaleDateString('th-TH', { 
    year: 'numeric', month: 'short', day: 'numeric', hour: '2-digit', minute: '2-digit' 
  })
}
</script>

<style scoped>
.animate-fade-in {
  animation: fadeIn 0.4s ease-out;
}
@keyframes fadeIn {
  from { opacity: 0; transform: translateY(10px); }
  to { opacity: 1; transform: translateY(0); }
}

.animate-spin-slow {
  animation: spin 3s linear infinite;
}

.hide-scrollbar::-webkit-scrollbar {
  display: none;
}
.hide-scrollbar {
  -ms-overflow-style: none;
  scrollbar-width: none;
}
</style>