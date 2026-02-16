<template>
  <div class="min-h-screen bg-gray-50 pb-20 font-sans">
    
    <Navbar />

    <main class="max-w-md mx-auto py-6 px-4">
      
      <div class="flex items-center gap-3 mb-6 bg-white p-4 rounded-xl shadow-sm border border-red-100">
        <div class="bg-red-100 p-2 rounded-lg text-red-600 text-xl animate-pulse">🚨</div>
        <div>
          <h2 class="text-xl font-bold text-gray-800">แจ้งสัตว์ป่วยฉุกเฉิน</h2>
          <p class="text-xs text-gray-500 font-medium">กรุณากรอกข้อมูลให้ครบถ้วนเพื่อให้หมอช่วยเหลือได้เร็วที่สุด</p>
        </div>
      </div>

      <form @submit.prevent="handleSubmit" class="space-y-5">
        
        <div class="bg-white p-5 rounded-xl shadow-sm border border-gray-100">
          <label class="block text-sm font-bold text-gray-700 mb-2">1. สัตว์ตัวไหนป่วย? <span class="text-red-500">*</span></label>
          
          <div v-if="animalStore.loading" class="text-sm text-gray-500 flex items-center gap-2">
            <span class="animate-spin h-4 w-4 border-2 border-red-500 border-t-transparent rounded-full"></span> 
            กำลังโหลดรายชื่อสัตว์...
          </div>
          
          <select v-else v-model="form.animal_id" required class="w-full border-gray-300 rounded-xl p-3 focus:ring-red-500 focus:border-red-500 bg-gray-50 font-medium transition shadow-inner">
            <option value="" disabled>-- กรุณาเลือกสัตว์ --</option>
            <option v-for="animal in animalStore.animals.filter(a => a.status !== 'sick')" :key="animal.id" :value="animal.id">
              {{ animal.code }} - {{ animal.name || 'ไม่มีชื่อ' }} ({{ animal.type === 'cow' ? 'วัว' : 'กระบือ' }})
            </option>
          </select>
          
          <div v-if="animalStore.animals.length === 0 && !animalStore.loading" class="mt-3 text-sm text-red-600 bg-red-50 p-3 rounded-lg border border-red-100 font-medium">
            * คุณยังไม่ได้เพิ่มข้อมูลสัตว์ กรุณาไปเพิ่มที่เมนู "ทะเบียนสัตว์" ก่อนทำการแจ้งป่วยนะครับ
          </div>
        </div>

        <div class="bg-white p-5 rounded-xl shadow-sm border border-gray-100">
          <label class="block text-sm font-bold text-gray-700 mb-2">2. อาการเป็นอย่างไร? <span class="text-red-500">*</span></label>
          <textarea v-model="form.symptoms" rows="3" required class="w-full border-gray-300 rounded-xl p-3 focus:ring-red-500 focus:border-red-500 bg-gray-50 transition shadow-inner" placeholder="เช่น ซึม ไม่กินหญ้า น้ำลายฟูมปาก มีไข้..."></textarea>
        </div>

        <div class="bg-white p-5 rounded-xl shadow-sm border border-gray-100">
          <label class="block text-sm font-bold text-gray-700 mb-2">3. เบอร์โทรติดต่อกลับ <span class="text-red-500">*</span></label>
          <input type="tel" v-model="form.contact_number" required class="w-full border-gray-300 rounded-xl p-3 focus:ring-red-500 focus:border-red-500 bg-gray-50 font-medium transition shadow-inner tracking-wide" placeholder="เช่น 0812345678" />
        </div>

        <div class="bg-white p-5 rounded-xl shadow-sm border border-gray-100">
          <label class="block text-sm font-bold text-gray-700 mb-2">4. 📸 รูปถ่ายอาการป่วย <span class="text-gray-400 font-normal">(เลือกได้หลายรูป)</span></label>
          
          <div class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-gray-300 border-dashed rounded-xl bg-gray-50 hover:bg-red-50 hover:border-red-300 transition relative group cursor-pointer">
            <div class="space-y-1 text-center">
              <svg class="mx-auto h-12 w-12 text-gray-400 group-hover:text-red-400 transition" stroke="currentColor" fill="none" viewBox="0 0 48 48"><path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" /></svg>
              <div class="flex text-sm text-gray-600 justify-center mt-2">
                <label class="relative cursor-pointer bg-white rounded-lg font-bold text-red-600 hover:text-red-500 focus-within:outline-none px-4 py-2 shadow-sm border border-red-100 transition">
                  <span>คลิกเพื่อถ่ายรูป / เลือกรูป</span>
                  <input type="file" @change="handleFileUpload" accept="image/*" capture="environment" multiple class="sr-only" />
                </label>
              </div>
              <p class="text-xs text-gray-500 mt-2">ไฟล์ละไม่เกิน 5MB</p>
            </div>
          </div>

          <div v-if="imagePreviews.length > 0" class="mt-4 bg-gray-50 p-3 rounded-xl border border-gray-100">
            <p class="text-xs font-bold text-gray-500 mb-2 uppercase tracking-wide">รูปที่เลือกไว้ ({{ imagePreviews.length }} รูป):</p>
            <div class="flex gap-3 overflow-x-auto pb-2 snap-x">
              <div v-for="(preview, index) in imagePreviews" :key="index" class="relative flex-shrink-0 snap-start">
                <img :src="preview" class="h-24 w-24 object-cover rounded-xl border border-gray-200 shadow-sm" />
                <button type="button" @click="removeImage(index)" class="absolute -top-2 -right-2 bg-red-500 text-white rounded-full p-1.5 shadow-md hover:bg-red-600 transition border-2 border-white" title="ลบรูปนี้">
                  <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
              </div>
            </div>
          </div>
        </div>

        <div class="bg-white p-5 rounded-xl shadow-sm border border-gray-100">
          <label class="block text-sm font-bold text-gray-700 mb-2">5. ตำแหน่งพิกัดฟาร์ม <span class="text-red-500">*</span></label>
          
          <div v-if="locationError" class="bg-red-50 text-red-600 p-3 rounded-lg text-sm mb-3 border border-red-100">
            {{ locationError }}
            <button type="button" @click="getCurrentLocation(false)" class="underline ml-2 text-red-800 font-bold">
              ลองใหม่ (แบบความแม่นยำต่ำ)
            </button>
          </div>

          <div v-if="form.latitude" class="bg-green-50 text-green-700 p-3 rounded-lg text-sm mb-3 flex items-center gap-2 border border-green-200 shadow-inner">
            <div class="bg-white p-1 rounded shadow-sm"><svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg></div>
            <div>
              <div class="font-bold">ระบุพิกัดฟาร์มเรียบร้อยแล้ว</div>
              <div class="text-xs opacity-80 font-mono">{{ form.latitude }}, {{ form.longitude }}</div>
            </div>
          </div>

          <button type="button" @click="getCurrentLocation(true)" :disabled="gettingLocation" class="w-full border-2 border-dashed border-gray-300 bg-gray-50 text-gray-700 font-bold py-3.5 px-4 rounded-xl flex items-center justify-center gap-2 hover:bg-blue-50 hover:border-blue-300 hover:text-blue-600 transition">
            <svg v-if="!gettingLocation" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
            <svg v-else class="animate-spin w-5 h-5" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
            {{ gettingLocation ? 'กำลังดึงพิกัด GPS...' : '📍 กดเพื่อระบุตำแหน่งปัจจุบัน' }}
          </button>
        </div>

        <button type="submit" :disabled="caseStore.loading" class="w-full bg-red-600 text-white font-bold py-4 rounded-xl shadow-lg hover:bg-red-700 disabled:bg-gray-400 disabled:shadow-none transition transform active:scale-95 text-lg flex items-center justify-center gap-2">
          <span v-if="caseStore.loading" class="animate-spin h-5 w-5 border-2 border-white border-t-transparent rounded-full"></span>
          {{ caseStore.loading ? 'กำลังส่งข้อมูล...' : '🚨 ส่งแจ้งเตือนด่วน' }}
        </button>

      </form>
    </main>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import Navbar from '../components/Navbar.vue' // ✅ Import Navbar เข้ามาใช้งาน
import { useAnimalStore } from '../stores/animal'
import { useCaseStore } from '../stores/case'
import { useRouter } from 'vue-router'
import Swal from 'sweetalert2'

const animalStore = useAnimalStore()
const caseStore = useCaseStore()
const router = useRouter()

const imageFiles = ref([])
const imagePreviews = ref([])

const gettingLocation = ref(false)
const locationError = ref(null)

const form = ref({
  animal_id: '',
  symptoms: '',
  contact_number: '', 
  latitude: null,
  longitude: null
})

onMounted(() => {
  animalStore.fetchAnimals()
})

const getCurrentLocation = (highAccuracy = true) => {
  if (!navigator.geolocation) {
    locationError.value = 'เบราว์เซอร์ของคุณไม่รองรับ GPS'
    return
  }

  gettingLocation.value = true
  locationError.value = null

  navigator.geolocation.getCurrentPosition(
    (position) => {
      form.value.latitude = position.coords.latitude
      form.value.longitude = position.coords.longitude
      gettingLocation.value = false
    },
    (error) => {
      console.error(error)
      if (highAccuracy && error.code === error.TIMEOUT) {
         console.log('High accuracy timed out, trying low accuracy...')
         getCurrentLocation(false)
         return
      }

      let errorMsg = 'ไม่สามารถดึงพิกัดได้'
      if (error.code === error.PERMISSION_DENIED) errorMsg = 'คุณปฏิเสธการเข้าถึงตำแหน่ง'
      else if (error.code === error.POSITION_UNAVAILABLE) errorMsg = 'ไม่พบสัญญาณ GPS'
      else if (error.code === error.TIMEOUT) errorMsg = 'ค้นหาสัญญาณนานเกินไป (Timeout)'
      
      locationError.value = errorMsg
      gettingLocation.value = false
    },
    { 
      enableHighAccuracy: highAccuracy, 
      timeout: 30000,
      maximumAge: 0 
    }
  )
}

const handleFileUpload = (event) => {
  const files = Array.from(event.target.files)
  imageFiles.value = [...imageFiles.value, ...files]
  const newPreviews = files.map(file => URL.createObjectURL(file))
  imagePreviews.value = [...imagePreviews.value, ...newPreviews]
}

const removeImage = (index) => {
  imageFiles.value.splice(index, 1)
  imagePreviews.value.splice(index, 1)
}

const handleSubmit = async () => {
  if (!form.value.latitude) {
    Swal.fire({
      icon: 'warning',
      title: 'ลืมระบุตำแหน่ง!',
      text: 'กรุณากดปุ่มเพื่อระบุพิกัด GPS ฟาร์มของคุณก่อนส่งแจ้งเตือน',
      confirmButtonColor: '#d33'
    })
    return
  }

  const formData = new FormData()
  formData.append('animal_id', form.value.animal_id)
  formData.append('symptoms', form.value.symptoms)
  formData.append('contact_number', form.value.contact_number) 
  formData.append('latitude', form.value.latitude)
  formData.append('longitude', form.value.longitude)
  
  if (imageFiles.value.length > 0) {
    imageFiles.value.forEach((file) => {
      formData.append('images[]', file) 
    })
  }

  try {
    await caseStore.createCase(formData)
    Swal.fire({
      icon: 'success',
      title: 'ส่งแจ้งเตือนสำเร็จ!',
      text: 'ข้อมูลและพิกัดถูกส่งไปหาสัตวแพทย์แล้ว',
      showConfirmButton: false,
      timer: 2000
    })
    router.push('/dashboard')
  } catch (error) {
    if (error.response && error.response.status === 401) {
      Swal.fire('เซสชั่นหมดอายุ', 'กรุณาเข้าสู่ระบบใหม่', 'error')
      router.push('/login')
    } else {
      Swal.fire('เกิดข้อผิดพลาด', error.response?.data?.message || 'กรุณาลองใหม่อีกครั้ง', 'error')
    }
  }
}
</script>