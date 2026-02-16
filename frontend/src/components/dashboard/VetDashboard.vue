<template>
  <div class="space-y-6 animate-fade-in-up font-sans">
    
    <div class="bg-gradient-to-r from-purple-700 to-indigo-800 rounded-2xl p-8 text-white shadow-lg relative overflow-hidden flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
      <div class="relative z-10">
        <h2 class="text-3xl font-bold">สวัสดี, คุณหมอ!</h2>
        <p class="mt-2 text-purple-100">มีเคสรอการช่วยเหลืออยู่ด้านล่างครับ</p>
        <div class="mt-4 inline-flex items-center gap-2 bg-white/20 px-4 py-2 rounded-lg backdrop-blur-sm border border-white/10">
            <span class="font-mono">License: {{ authStore.user?.veterinarian?.license_number }}</span>
        </div>
      </div>
      
      <button @click="router.push('/vet-history')" class="relative z-10 bg-white text-purple-700 hover:bg-purple-50 px-6 py-3 rounded-xl font-bold shadow-md transition flex items-center gap-2 transform hover:-translate-y-1">
        <span class="text-xl">📁</span> ดูประวัติการรักษาของฉัน
      </button>
    </div>

    <div class="flex p-1.5 bg-purple-100/50 rounded-2xl mb-6 shadow-inner overflow-x-auto snap-x hide-scrollbar">
      <button @click="activeVetTab = 'waiting'" 
              class="flex-1 min-w-[150px] py-3.5 rounded-xl font-bold transition-all duration-300 flex items-center justify-center gap-2 text-sm sm:text-base snap-start"
              :class="activeVetTab === 'waiting' ? 'bg-white shadow-md text-red-600' : 'text-gray-500 hover:text-gray-700 hover:bg-white/50'">
        🚨 เคสใหม่รอรับ
        <span v-if="caseStore.pendingCases.length > 0" class="bg-red-500 text-white text-[10px] px-2 py-0.5 rounded-full">{{ caseStore.pendingCases.length }}</span>
      </button>

      <button @click="activeVetTab = 'in_progress'" 
              class="flex-1 min-w-[150px] py-3.5 rounded-xl font-bold transition-all duration-300 flex items-center justify-center gap-2 text-sm sm:text-base snap-start"
              :class="activeVetTab === 'in_progress' ? 'bg-white shadow-md text-blue-600' : 'text-gray-500 hover:text-gray-700 hover:bg-white/50'">
        🚙 งานที่กำลังรักษา
        <span v-if="caseStore.myTasks.length > 0" class="bg-blue-500 text-white text-[10px] px-2 py-0.5 rounded-full">{{ caseStore.myTasks.length }}</span>
      </button>
    </div>

    <div>
      <div v-if="activeVetTab === 'waiting'" class="animate-fade-in">
        <div v-if="caseStore.pendingCases.length === 0" class="bg-white p-12 rounded-3xl shadow-sm text-center border border-dashed border-red-200">
          <div class="text-red-200 text-7xl mb-4">✨</div>
          <h3 class="text-xl font-bold text-red-800">ไม่มีเคสใหม่ในขณะนี้</h3>
          <p class="text-red-600/70 mt-2 font-medium">ระบบจะคอยดึงข้อมูลให้อัตโนมัติ จิบกาแฟรอได้เลยครับ ☕</p>
        </div>
        
        <div v-else class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
          <div v-for="c in caseStore.pendingCases" :key="c.id" class="bg-white rounded-2xl shadow-sm border border-gray-200 hover:shadow-md hover:border-red-300 transition relative flex flex-col h-full overflow-hidden border-t-4 border-t-red-500">
            <span class="absolute top-3 right-3 text-xs font-bold text-red-600 bg-red-100 px-2.5 py-1 rounded-full animate-pulse">Waiting</span>

            <div class="p-5 flex gap-4 items-center border-b border-gray-50 bg-red-50/20">
              <div class="w-16 h-16 bg-gray-100 rounded-xl flex-shrink-0 overflow-hidden border border-gray-200 shadow-sm relative">
                <img v-if="c.image_urls && c.image_urls.length > 0" :src="c.image_urls[0]" class="w-full h-full object-cover">
                <img v-else-if="c.image_url" :src="c.image_url" class="w-full h-full object-cover">
                <div v-else class="w-full h-full flex items-center justify-center text-gray-400 text-2xl">🐮</div>
              </div>
              <div>
                <h4 class="font-extrabold text-lg text-gray-900 leading-tight">No. {{ c.animal?.code }}</h4>
                <p class="text-sm font-bold text-gray-500">{{ c.animal?.type === 'cow' ? '🐄 วัว' : '🐃 กระบือ' }}</p>
              </div>
            </div>

            <div class="p-5 flex-1 flex flex-col gap-3">
              <div class="bg-gray-50 rounded-xl p-3 border border-gray-100">
                <p class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-1">🚨 อาการ</p>
                <p class="text-sm font-medium text-gray-800">{{ c.symptoms }}</p>
              </div>

              <div class="space-y-1.5 text-sm text-gray-700">
                <p class="flex items-start gap-2"><span class="font-bold min-w-[60px] text-gray-500">📍 ฟาร์ม:</span> <span class="font-semibold">{{ c.owner?.farm_name || 'ไม่ระบุ' }}</span></p>
                <p class="flex items-start gap-2"><span class="font-bold min-w-[60px] text-gray-500">🏡 ที่อยู่:</span> <span class="leading-tight text-xs">{{ c.owner?.address || 'ไม่ได้ระบุที่อยู่' }}</span></p>
                <p class="flex items-center gap-2 mt-2">
                  <span class="font-bold min-w-[60px] text-gray-500">📞 ติดต่อ:</span> 
                  <a v-if="c.contact_number" :href="`tel:${c.contact_number}`" class="text-blue-600 font-bold hover:underline bg-blue-50 px-2 py-0.5 rounded">{{ c.contact_number }}</a>
                  <span v-else class="text-gray-400">ไม่ระบุ</span>
                </p>
              </div>

              <div v-if="(c.image_urls && c.image_urls.length > 0) || c.image_url" class="mt-2 pt-3 border-t border-gray-100">
                  <p class="text-xs font-bold text-gray-400 mb-2">📸 รูปถ่ายแนบมา</p>
                  <div class="flex gap-2 overflow-x-auto pb-1 snap-x">
                    <template v-if="c.image_urls && c.image_urls.length > 0">
                        <a v-for="(img, idx) in c.image_urls" :key="idx" :href="img" target="_blank" class="flex-shrink-0 snap-start">
                          <img :src="img" class="h-12 w-12 object-cover rounded-lg border border-gray-200">
                        </a>
                    </template>
                    <template v-else-if="c.image_url">
                        <a :href="c.image_url" target="_blank">
                          <img :src="c.image_url" class="h-12 w-12 object-cover rounded-lg border border-gray-200">
                        </a>
                    </template>
                  </div>
              </div>
            </div>

            <div class="p-4 bg-gray-50 border-t border-gray-100 flex gap-2 mt-auto">
              <a v-if="c.latitude" :href="`https://maps.google.com/?q=${c.latitude},${c.longitude}`" target="_blank" class="flex-1 bg-white border border-gray-300 text-gray-700 py-2.5 rounded-xl text-center text-sm font-bold hover:bg-gray-100 shadow-sm flex items-center justify-center gap-1.5 transition">
                📍 แผนที่
              </a>
              <button @click="acceptJob(c.id)" class="flex-1 bg-indigo-600 text-white py-2.5 rounded-xl text-sm font-bold hover:bg-indigo-700 shadow-md transition flex items-center justify-center gap-1.5">
                ✅ รับงานนี้
              </button>
            </div>
          </div>
        </div>
      </div>

      <div v-if="activeVetTab === 'in_progress'" class="animate-fade-in">
        <div v-if="caseStore.myTasks.length === 0" class="bg-white p-12 rounded-3xl shadow-sm text-center border border-dashed border-blue-200">
          <div class="text-blue-200 text-7xl mb-4">🚙</div>
          <h3 class="text-xl font-bold text-blue-800">ไม่มีงานที่กำลังรักษา</h3>
        </div>
        
        <div v-else class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
          <div v-for="task in caseStore.myTasks" :key="task.id" class="bg-white rounded-2xl shadow-md border border-blue-200 hover:shadow-lg hover:border-blue-400 transition relative flex flex-col h-full overflow-hidden border-t-4 border-t-blue-500">
            <span class="absolute top-3 right-3 text-xs font-bold text-white bg-blue-500 px-2.5 py-1 rounded-full shadow-sm animate-pulse">In Progress</span>

            <div class="p-5 flex gap-4 items-center border-b border-blue-50 bg-blue-50/40">
              <div class="w-16 h-16 bg-blue-100 rounded-xl flex-shrink-0 overflow-hidden border border-blue-200 shadow-sm relative">
                <img v-if="task.image_urls && task.image_urls.length > 0" :src="task.image_urls[0]" class="w-full h-full object-cover">
                <img v-else-if="task.image_url" :src="task.image_url" class="w-full h-full object-cover">
                <div v-else class="w-full h-full flex items-center justify-center text-blue-400 text-2xl">🐮</div>
              </div>
              <div>
                <h4 class="font-extrabold text-lg text-blue-900 leading-tight">No. {{ task.animal?.code }}</h4>
                <p class="text-sm font-bold text-blue-600">{{ task.animal?.type === 'cow' ? '🐄 วัว' : '🐃 กระบือ' }}</p>
              </div>
            </div>

            <div class="p-5 flex-1 flex flex-col gap-3">
              <div class="bg-blue-50/50 rounded-xl p-3 border border-blue-100">
                <p class="text-xs font-bold text-blue-600 uppercase tracking-wider mb-1">🚨 อาการ</p>
                <p class="text-sm font-medium text-gray-800">{{ task.symptoms }}</p>
              </div>

              <div class="space-y-1.5 text-sm text-gray-700">
                <p class="flex items-start gap-2"><span class="font-bold min-w-[60px] text-gray-500">📍 ฟาร์ม:</span> <span class="font-semibold">{{ task.owner?.farm_name || 'ไม่ระบุ' }}</span></p>
                <p class="flex items-start gap-2"><span class="font-bold min-w-[60px] text-gray-500">🏡 ที่อยู่:</span> <span class="leading-tight text-xs">{{ task.owner?.address || 'ไม่ได้ระบุที่อยู่' }}</span></p>
                <p class="flex items-center gap-2 mt-2">
                  <span class="font-bold min-w-[60px] text-gray-500">📞 ติดต่อ:</span> 
                  <a v-if="task.contact_number" :href="`tel:${task.contact_number}`" class="text-blue-700 font-bold hover:underline bg-blue-100 px-2 py-0.5 rounded">{{ task.contact_number }}</a>
                </p>
              </div>
              
              <div v-if="(task.image_urls && task.image_urls.length > 0) || task.image_url" class="mt-2 pt-3 border-t border-gray-100">
                  <p class="text-xs font-bold text-gray-400 mb-2">📸 รูปถ่ายแนบมา</p>
                  <div class="flex gap-2 overflow-x-auto pb-1 snap-x">
                    <template v-if="task.image_urls && task.image_urls.length > 0">
                        <a v-for="(img, idx) in task.image_urls" :key="idx" :href="img" target="_blank" class="flex-shrink-0 snap-start">
                          <img :src="img" class="h-12 w-12 object-cover rounded-lg border border-blue-100">
                        </a>
                    </template>
                    <template v-else-if="task.image_url">
                        <a :href="task.image_url" target="_blank">
                          <img :src="task.image_url" class="h-12 w-12 object-cover rounded-lg border border-blue-100">
                        </a>
                    </template>
                  </div>
              </div>
            </div>

            <div class="p-4 bg-blue-50/50 border-t border-blue-100 flex gap-2 mt-auto">
              <a v-if="task.latitude" :href="`https://maps.google.com/?q=${task.latitude},${task.longitude}`" target="_blank" class="bg-white border border-blue-200 text-blue-700 px-4 py-2.5 rounded-xl text-sm font-bold hover:bg-blue-100 shadow-sm flex items-center justify-center transition" title="เปิดแผนที่">
                📍
              </a>
              <button @click="openTreatmentModal(task)" class="flex-1 bg-green-600 text-white py-2.5 rounded-xl text-sm font-bold hover:bg-green-700 shadow-md transition flex items-center justify-center gap-1.5">
                📝 บันทึกผล / ปิดงาน
              </button>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div v-if="showModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50 px-4">
      <div class="bg-white rounded-2xl shadow-2xl w-full max-w-lg overflow-hidden transform transition-all">
        <div class="px-6 py-4 bg-green-50 border-b border-green-100 flex justify-between items-center">
          <h3 class="font-bold text-green-900 flex items-center gap-2">📝 บันทึกผลการรักษา</h3>
          <button @click="showModal = false" class="text-gray-400 hover:text-red-500 transition text-2xl font-bold">×</button>
        </div>
        
        <form @submit.prevent="submitTreatment" class="p-6 space-y-4 max-h-[80vh] overflow-y-auto">
          <div>
            <label class="block text-sm font-bold text-gray-700 mb-1">การวินิจฉัยโรค (เพื่อเก็บสถิติ) <span class="text-red-500">*</span></label>
            <select v-model="treatmentForm.diagnosis" required class="w-full rounded-xl border border-gray-300 p-3 bg-gray-50 focus:bg-white focus:ring-green-500 transition">
              <option value="" disabled>-- เลือกโรคที่พบ --</option>
              <option v-for="disease in diseaseList" :key="disease" :value="disease">{{ disease }}</option>
            </select>
            
            <div v-if="treatmentForm.diagnosis === 'อื่นๆ (โปรดระบุ)'" class="mt-2">
              <input v-model="treatmentForm.custom_diagnosis" type="text" required placeholder="พิมพ์ระบุโรคที่นี่..." class="w-full rounded-xl border border-gray-300 p-3 focus:ring-green-500 transition">
            </div>
          </div>

          <div>
            <label class="block text-sm font-bold text-gray-700 mb-1">รายละเอียดการรักษา <span class="text-red-500">*</span></label>
            <textarea v-model="treatmentForm.treatment_details" required rows="3" class="w-full rounded-xl border border-gray-300 p-3 focus:ring-green-500 transition bg-gray-50" placeholder="เช่น ฉีดยาแก้อักเสบ, ให้วิตามิน..."></textarea>
          </div>
          
          <div>
            <label class="block text-sm font-bold text-gray-700 mb-1">ยาที่ใช้</label>
            <input v-model="treatmentForm.medicine" type="text" class="w-full rounded-xl border border-gray-300 p-3 focus:ring-green-500 transition bg-gray-50" placeholder="เช่น Penicillin 10cc">
          </div>
          
          <div>
            <label class="block text-sm font-bold text-gray-700 mb-1">เบอร์โทรสัตวแพทย์ <span class="text-gray-400 font-normal text-xs">(เพื่อให้เกษตรกรติดต่อ)</span></label>
            <input v-model="treatmentForm.vet_phone" type="tel" class="w-full rounded-xl border border-gray-300 p-3 focus:ring-green-500 transition bg-gray-50" placeholder="เช่น 0891234567">
          </div>

          <div class="grid grid-cols-2 gap-4">
            <div>
              <label class="block text-sm font-bold text-gray-700 mb-1">ค่ารักษา (บาท)</label>
              <input v-model="treatmentForm.price" type="number" class="w-full rounded-xl border border-gray-300 p-3 focus:ring-green-500 transition bg-gray-50" placeholder="0">
            </div>
            <div>
              <label class="block text-sm font-bold text-gray-700 mb-1">นัดดูอาการ</label>
              <input v-model="treatmentForm.next_appointment" type="date" class="w-full rounded-xl border border-gray-300 p-3 focus:ring-green-500 transition bg-gray-50">
            </div>
          </div>
          
          <div class="mt-8 flex gap-3 pt-2 border-t border-gray-100">
            <button type="button" @click="showModal = false" class="flex-1 bg-gray-100 text-gray-700 py-3 rounded-xl font-bold hover:bg-gray-200 transition">ยกเลิก</button>
            <button type="submit" class="flex-1 bg-green-600 text-white py-3 rounded-xl font-bold hover:bg-green-700 shadow-md transition">บันทึกและปิดงาน</button>
          </div>
        </form>
      </div>
    </div>

  </div>
</template>

<script setup>
import { ref, onMounted, onUnmounted } from 'vue' // ✅ นำเข้า onUnmounted เพื่อใช้เคลียร์เวลา
import { useRouter } from 'vue-router'
import { useAuthStore } from '../../stores/auth'
import { useCaseStore } from '../../stores/case'
import Swal from 'sweetalert2'

const authStore = useAuthStore()
const caseStore = useCaseStore()
const router = useRouter()

const activeVetTab = ref('waiting')
const showModal = ref(false)
const selectedCaseId = ref(null)

let refreshTimer = null // ✅ ตัวแปรเก็บ Timer สำหรับทำ Auto-Refresh

const diseaseList = [
  'โรคปากและเท้าเปื่อย (FMD)',
  'โรคลัมปีสกิน (LSD)',
  'โรคคอบวม (HS)',
  'โรคไข้ขาแข็ง (BEF)',
  'โรคแท้งติดต่อ (Brucellosis)',
  'พยาธิเม็ดเลือด',
  'พยาธิทางเดินอาหาร',
  'ท้องอืด (Bloat)',
  'เต้านมอักเสบ (Mastitis)',
  'อื่นๆ (โปรดระบุ)'
]

const treatmentForm = ref({ 
  diagnosis: '', 
  custom_diagnosis: '', 
  treatment_details: '', 
  medicine: '', 
  vet_phone: '', 
  price: '', 
  next_appointment: '' 
})

// ✅ ฟังก์ชันดึงข้อมูล (เอาไว้เรียกใช้ซ้ำๆ)
const fetchVetData = async () => {
  await caseStore.fetchPendingCases() 
  await caseStore.fetchMyTasks() 
}

onMounted(() => {
  // 1. ดึงข้อมูลครั้งแรกเมื่อเปิดหน้า
  fetchVetData() 

  // 2. ตั้งค่าให้แอบดึงข้อมูลอัตโนมัติทุกๆ 10 วินาที (10,000 ms)
  refreshTimer = setInterval(() => {
    fetchVetData()
  }, 10000)
})

// ✅ สำคัญมาก: เมื่อหมอกดออกจากหน้านี้ ต้องล้างเวลาทิ้ง ไม่ให้มันโหลดหลังบ้านค้างไว้
onUnmounted(() => {
  if (refreshTimer) {
    clearInterval(refreshTimer)
  }
})

const acceptJob = async (id) => {
  const result = await Swal.fire({ 
    title: 'ยืนยันรับเคสนี้?', 
    text: "คุณจะรับหน้าที่ไปตรวจรักษาสัตว์ตัวนี้", 
    icon: 'question', 
    showCancelButton: true, 
    confirmButtonColor: '#4f46e5', 
    cancelButtonColor: '#d33', 
    confirmButtonText: 'รับงานเลย!', 
    cancelButtonText: 'ยกเลิก' 
  })
  if(result.isConfirmed) {
    try {
      await caseStore.acceptCase(id)
      Swal.fire({ icon: 'success', title: 'รับงานสำเร็จ!', text: 'เคสถูกย้ายไปที่ช่องกำลังรักษาแล้ว', showConfirmButton: false, timer: 1500 })
      activeVetTab.value = 'in_progress' 
      fetchVetData() // อัปเดตข้อมูลทันทีหลังกดรับงาน
    } catch (e) { 
      Swal.fire('เกิดข้อผิดพลาด', 'ไม่สามารถรับงานได้', 'error') 
    }
  }
}

const openTreatmentModal = (task) => {
  selectedCaseId.value = task.id
  treatmentForm.value = { diagnosis: '', custom_diagnosis: '', treatment_details: '', medicine: '', vet_phone: '', price: '', next_appointment: '' }
  showModal.value = true
}

const submitTreatment = async () => {
  try {
    const finalDiagnosis = treatmentForm.value.diagnosis === 'อื่นๆ (โปรดระบุ)' 
      ? treatmentForm.value.custom_diagnosis 
      : treatmentForm.value.diagnosis
      
    const payload = { 
      diagnosis: finalDiagnosis, 
      treatment_details: treatmentForm.value.treatment_details, 
      medicine: treatmentForm.value.medicine, 
      vet_phone: treatmentForm.value.vet_phone, 
      price: treatmentForm.value.price, 
      next_appointment: treatmentForm.value.next_appointment 
    }
    
    await caseStore.finishCase(selectedCaseId.value, payload)
    showModal.value = false
    Swal.fire({ icon: 'success', title: 'เยี่ยมมากคุณหมอ!', text: 'บันทึกผลการรักษาเรียบร้อยแล้ว', showConfirmButton: false, timer: 2000 })
    fetchVetData() // อัปเดตข้อมูลทันทีหลังปิดงาน
  } catch (e) { 
    Swal.fire('เกิดข้อผิดพลาด', 'ไม่สามารถบันทึกข้อมูลได้', 'error') 
  }
}
</script>

<style scoped>
.animate-fade-in-up { animation: fadeInUp 0.5s ease-out; }
@keyframes fadeInUp { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }

.animate-fade-in { animation: fadeIn 0.3s ease-in-out; }
@keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }

.hide-scrollbar::-webkit-scrollbar { display: none; }
.hide-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
</style>