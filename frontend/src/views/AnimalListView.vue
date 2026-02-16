<template>
  <div class="min-h-screen bg-gray-50 pb-20 font-sans">
    
    <Navbar />

    <main class="max-w-7xl mx-auto py-8 px-4">
      
      <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-200 mb-8 flex flex-col md:flex-row flex-wrap gap-4 items-end justify-between">
        
        <div class="flex items-center gap-3 w-full md:w-auto mb-2 md:mb-0">
          <div class="bg-green-100 p-2 rounded-lg text-green-600 text-xl">🐄</div>
          <h2 class="text-xl font-bold text-gray-800 whitespace-nowrap">ทะเบียนสัตว์ในฟาร์ม</h2>
        </div>

        <div class="w-full md:flex-1 relative">
          <label class="block text-xs font-bold text-gray-500 uppercase tracking-wide mb-1">ค้นหาจากข้อความ</label>
          <div class="relative">
            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
              <svg class="h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" /></svg>
            </div>
            <input v-model="searchQuery" @keyup.enter="handleSearch" type="text" placeholder="พิมพ์เบอร์หู หรือ ชื่อเรียก..." class="pl-10 block w-full rounded-xl border-gray-300 bg-gray-50 p-2.5 focus:ring-green-500 focus:border-green-500 transition shadow-inner">
          </div>
        </div>

        <div class="w-full md:w-auto flex gap-2 flex-wrap">
          <div>
            <label class="block text-xs font-bold text-gray-500 uppercase tracking-wide mb-1">ชนิดสัตว์</label>
            <select v-model="filterType" class="block w-full md:w-32 rounded-xl border-gray-300 bg-gray-50 p-2.5 focus:ring-green-500 transition shadow-inner text-sm font-medium">
              <option value="">ทุกชนิด</option>
              <option value="cow">🐄 วัว</option>
              <option value="buffalo">🐃 กระบือ</option>
            </select>
          </div>

          <div>
            <label class="block text-xs font-bold text-gray-500 uppercase tracking-wide mb-1">เพศ</label>
            <select v-model="filterGender" class="block w-full md:w-32 rounded-xl border-gray-300 bg-gray-50 p-2.5 focus:ring-green-500 transition shadow-inner text-sm font-medium">
              <option value="">ทุกเพศ</option>
              <option value="male">ตัวผู้</option>
              <option value="female">ตัวเมีย</option>
            </select>
          </div>

          <div>
            <label class="block text-xs font-bold text-gray-500 uppercase tracking-wide mb-1">สถานะ</label>
            <select v-model="filterStatus" class="block w-full md:w-36 rounded-xl border-gray-300 bg-gray-50 p-2.5 focus:ring-green-500 transition shadow-inner font-semibold text-sm" :class="filterStatus === 'sick' ? 'text-red-600' : 'text-gray-700'">
              <option value="" class="text-gray-700">ทั้งหมด</option>
              <option value="healthy" class="text-green-600">🟢 ปกติ</option>
              <option value="sick" class="text-red-600">🚨 ป่วย</option>
            </select>
          </div>
        </div>

        <div class="w-full md:w-auto flex items-center gap-2 h-[42px] mt-auto">
          <button @click="openAddModal" class="bg-green-600 text-white px-5 py-2.5 rounded-xl shadow-sm hover:bg-green-700 font-bold flex items-center justify-center gap-2 transition w-full md:w-auto h-full text-sm">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
            เพิ่มสัตว์ใหม่
          </button>
          
          <button v-if="searchQuery || filterType || filterGender || filterStatus" @click="clearSearch" class="bg-gray-100 border border-gray-200 text-gray-600 px-3 py-2.5 rounded-xl font-bold hover:bg-gray-200 transition h-full" title="ล้างการค้นหา">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
          </button>
        </div>
        
      </div>
      
      <div v-if="animalStore.loading && filteredAnimals.length === 0" class="text-center py-20">
        <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-green-600 mx-auto"></div>
        <p class="mt-4 text-green-600 font-medium">กำลังโหลดข้อมูล...</p>
      </div>

      <div v-else-if="filteredAnimals.length === 0" class="text-center py-24 bg-white rounded-2xl shadow-sm border border-dashed border-gray-300">
        <div class="text-gray-300 text-6xl mb-4">🐄</div>
        <h3 class="text-xl font-bold text-gray-800">ไม่พบข้อมูลสัตว์</h3>
        <p class="text-gray-500 mt-2">ลองเปลี่ยนคำค้นหา หรือ ล้างตัวกรองทั้งหมดดูนะครับ</p>
      </div>

      <div v-else class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
        <div v-for="animal in filteredAnimals" :key="animal.id" class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden relative group hover:shadow-lg hover:border-green-300 transition duration-300">
          
          <div class="absolute top-2 left-2 z-10 opacity-0 group-hover:opacity-100 transition-opacity duration-200 flex gap-1 bg-black/30 p-1 rounded-lg backdrop-blur-sm">
            <button @click="openEditModal(animal)" class="bg-yellow-500 text-white p-2 rounded-md shadow hover:bg-yellow-600 transition" title="แก้ไขข้อมูล">
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
            </button>
            <button @click="confirmDelete(animal.id)" class="bg-red-600 text-white p-2 rounded-md shadow hover:bg-red-700 transition" title="ลบออกจากระบบ">
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
            </button>
          </div>

          <div class="h-48 w-full relative bg-gray-100 border-b border-gray-100">
            <img v-if="animal.image" :src="`http://localhost:8000/storage/${animal.image}`" class="h-full w-full object-cover" />
            <div v-else class="h-full w-full flex items-center justify-center text-gray-300 bg-gray-50 border-b border-gray-100"><span class="text-6xl">🐮</span></div>
            
            <span class="absolute top-3 right-3 px-3 py-1 rounded-full text-xs font-bold text-white shadow-sm border border-white/20" :class="animal.type === 'cow' ? 'bg-orange-500' : 'bg-gray-800'">
              {{ animal.type === 'cow' ? '🐄 วัว' : '🐃 กระบือ' }}
            </span>

            <span v-if="animal.status === 'sick'" class="absolute bottom-3 right-3 px-3 py-1 rounded-full text-xs font-bold text-white bg-red-600 shadow-md animate-pulse">
              🚨 ป่วย (กำลังรักษา)
            </span>
          </div>
          
          <div class="p-5">
            <div class="flex justify-between items-start mb-2">
              <div class="text-xs font-bold text-gray-500 uppercase tracking-wider bg-gray-100 px-2 py-1 rounded border border-gray-200">No. {{ animal.code }}</div>
            </div>
            <h3 class="font-extrabold text-gray-900 text-xl truncate">{{ animal.name || 'ไม่มีชื่อเรียก' }}</h3>
            
            <div class="mt-4 grid grid-cols-2 gap-2 text-sm text-gray-600 bg-gray-50 p-3 rounded-xl border border-gray-100">
              <div class="flex flex-col"><span class="text-xs text-gray-400 font-bold mb-0.5">เพศ</span><span class="font-medium text-gray-800">{{ animal.gender === 'male' ? '♂️ ตัวผู้' : '♀️ ตัวเมีย' }}</span></div>
              <div class="flex flex-col"><span class="text-xs text-gray-400 font-bold mb-0.5">สายพันธุ์</span><span class="font-medium text-gray-800 truncate">{{ animal.breed || 'ไม่ระบุ' }}</span></div>
            </div>
          </div>

        </div>
      </div>

      <div v-if="animalStore.pagination.last_page > 1" class="mt-10 flex justify-center items-center gap-2">
        <button :disabled="animalStore.pagination.current_page === 1" @click="changePage(animalStore.pagination.current_page - 1)" class="px-4 py-2 border border-gray-300 rounded-xl bg-white text-gray-700 font-medium disabled:opacity-50 disabled:bg-gray-100 hover:bg-gray-50 transition shadow-sm">« กลับ</button>
        
        <div class="flex items-center gap-1 mx-2">
          <span class="text-sm text-gray-500 font-medium">หน้า</span>
          <span class="px-3 py-1 bg-green-100 text-green-800 font-bold rounded-lg border border-green-200">{{ animalStore.pagination.current_page }}</span>
          <span class="text-sm text-gray-500 font-medium">จาก {{ animalStore.pagination.last_page }}</span>
        </div>

        <button :disabled="animalStore.pagination.current_page === animalStore.pagination.last_page" @click="changePage(animalStore.pagination.current_page + 1)" class="px-4 py-2 border border-gray-300 rounded-xl bg-white text-gray-700 font-medium disabled:opacity-50 disabled:bg-gray-100 hover:bg-gray-50 transition shadow-sm">ถัดไป »</button>
      </div>

    </main>

    <div v-if="showModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50 px-4">
      <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md overflow-hidden transform transition-all">
        <div class="px-6 py-4 bg-gray-50 border-b flex justify-between items-center">
          <h3 class="font-bold text-gray-900 text-lg flex items-center gap-2">
            <span class="text-green-600">{{ isEditing ? '✏️' : '➕' }}</span> 
            {{ isEditing ? 'แก้ไขข้อมูลสัตว์' : 'ลงทะเบียนสัตว์ใหม่' }}
          </h3>
          <button @click="showModal = false" class="text-gray-400 hover:text-red-500 transition text-2xl font-bold">&times;</button>
        </div>
        
        <form @submit.prevent="handleSubmit" class="p-6 space-y-5 max-h-[85vh] overflow-y-auto">
          <div><label class="block text-sm font-bold text-gray-700 mb-1">เบอร์หู / รหัสประจำตัว <span class="text-red-500">*</span></label><input v-model="form.code" type="text" required placeholder="เช่น C001" class="block w-full rounded-xl border-gray-300 bg-gray-50 p-2.5 focus:ring-green-500 focus:border-green-500 transition"></div>
          <div><label class="block text-sm font-bold text-gray-700 mb-1">ชื่อเรียก <span class="text-gray-400 font-normal">(ถ้ามี)</span></label><input v-model="form.name" type="text" placeholder="เช่น เจ้าทุย, ทองดี" class="block w-full rounded-xl border-gray-300 bg-gray-50 p-2.5 focus:ring-green-500 focus:border-green-500 transition"></div>
          
          <div class="grid grid-cols-2 gap-4">
            <div><label class="block text-sm font-bold text-gray-700 mb-1">ชนิดสัตว์ <span class="text-red-500">*</span></label><select v-model="form.type" class="block w-full rounded-xl border-gray-300 bg-gray-50 p-2.5 focus:ring-green-500 focus:border-green-500 transition"><option value="cow">🐄 วัว</option><option value="buffalo">🐃 กระบือ</option></select></div>
            <div><label class="block text-sm font-bold text-gray-700 mb-1">เพศ <span class="text-red-500">*</span></label><select v-model="form.gender" class="block w-full rounded-xl border-gray-300 bg-gray-50 p-2.5 focus:ring-green-500 focus:border-green-500 transition"><option value="male">ตัวผู้</option><option value="female">ตัวเมีย</option></select></div>
          </div>
          
          <div><label class="block text-sm font-bold text-gray-700 mb-1">สายพันธุ์ <span class="text-gray-400 font-normal">(ถ้ามี)</span></label><input v-model="form.breed" type="text" placeholder="เช่น บราห์มัน, ชาโรเลส์" class="block w-full rounded-xl border-gray-300 bg-gray-50 p-2.5 focus:ring-green-500 focus:border-green-500 transition"></div>
          
          <div>
            <label class="block text-sm font-bold text-gray-700 mb-1">อัปเดตรูปถ่าย <span class="text-xs font-normal text-gray-500">(เว้นว่างถ้าไม่เปลี่ยน)</span></label>
            <input type="file" @change="handleFileUpload" accept="image/*" class="block w-full text-sm text-gray-500 file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-sm file:font-bold file:bg-green-100 file:text-green-700 hover:file:bg-green-200 transition cursor-pointer bg-gray-50 border border-gray-300 rounded-xl" />
          </div>
          
          <div class="mt-8 flex gap-3 pt-2">
            <button type="button" @click="showModal = false" class="flex-1 bg-gray-100 text-gray-700 py-3 rounded-xl font-bold hover:bg-gray-200 transition">ยกเลิก</button>
            <button type="submit" :disabled="animalStore.loading" class="flex-1 bg-green-600 text-white py-3 rounded-xl font-bold hover:bg-green-700 shadow-md disabled:bg-gray-400 transition flex items-center justify-center gap-2">
              <span v-if="animalStore.loading" class="animate-spin h-5 w-5 border-2 border-white border-t-transparent rounded-full"></span>
              {{ animalStore.loading ? 'กำลังบันทึก...' : 'บันทึกข้อมูล' }}
            </button>
          </div>
        </form>
      </div>
    </div>

  </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue'
import Navbar from '../components/Navbar.vue' // ✅ Import Navbar เข้ามาใช้งาน
import { useAnimalStore } from '../stores/animal'
import Swal from 'sweetalert2'

const animalStore = useAnimalStore()
const showModal = ref(false)
const isEditing = ref(false) 
const editId = ref(null) 
const imageFile = ref(null)

const searchQuery = ref('')
const filterType = ref('')
const filterGender = ref('')
const filterStatus = ref('')

const form = ref({ code: '', name: '', type: 'cow', gender: 'male', breed: '' })

onMounted(() => {
  animalStore.fetchAnimals() 
})

const filteredAnimals = computed(() => {
  if (!animalStore.animals) return []
  
  return animalStore.animals.filter(animal => {
    const query = searchQuery.value.toLowerCase()
    
    const matchSearch = 
      (animal.code || '').toLowerCase().includes(query) ||
      (animal.name || '').toLowerCase().includes(query) ||
      (animal.breed || '').toLowerCase().includes(query)
      
    const matchType = filterType.value === '' || animal.type === filterType.value
    const matchGender = filterGender.value === '' || animal.gender === filterGender.value
    const matchStatus = filterStatus.value === '' || animal.status === filterStatus.value

    return matchSearch && matchType && matchGender && matchStatus
  })
})

const openAddModal = () => {
  isEditing.value = false
  editId.value = null
  form.value = { code: '', name: '', type: 'cow', gender: 'male', breed: '' }
  imageFile.value = null
  showModal.value = true
}

const openEditModal = (animal) => {
  isEditing.value = true
  editId.value = animal.id
  form.value = { 
    code: animal.code, 
    name: animal.name || '', 
    type: animal.type, 
    gender: animal.gender, 
    breed: animal.breed || '' 
  }
  imageFile.value = null
  showModal.value = true
}

const handleSearch = () => {
  animalStore.fetchAnimals(1, searchQuery.value)
}

const clearSearch = () => { 
  searchQuery.value = ''
  filterType.value = ''
  filterGender.value = ''
  filterStatus.value = ''
  animalStore.fetchAnimals(1) 
}

const changePage = (page) => animalStore.fetchAnimals(page, searchQuery.value)

const handleFileUpload = (event) => {
  imageFile.value = event.target.files[0]
}

const confirmDelete = async (id) => {
  const result = await Swal.fire({
    title: 'ยืนยันการลบสัตว์ตัวนี้?',
    text: "ลบแล้วจะไม่สามารถกู้คืนข้อมูลและประวัติการรักษาได้!",
    icon: 'warning',
    showCancelButton: true,
    confirmButtonColor: '#d33',
    cancelButtonColor: '#6b7280',
    confirmButtonText: '🚨 ยืนยันการลบ',
    cancelButtonText: 'ยกเลิก'
  })

  if (result.isConfirmed) {
    try {
      await animalStore.deleteAnimal(id)
      Swal.fire({ icon: 'success', title: 'ลบข้อมูลสำเร็จ!', showConfirmButton: false, timer: 1500 })
      animalStore.fetchAnimals(animalStore.pagination.current_page, searchQuery.value) 
    } catch (error) {
      Swal.fire('เกิดข้อผิดพลาด', 'ไม่สามารถลบข้อมูลได้', 'error')
    }
  }
}

const handleSubmit = async () => {
  const formData = new FormData()
  formData.append('code', form.value.code)
  formData.append('name', form.value.name)
  formData.append('type', form.value.type)
  formData.append('gender', form.value.gender)
  formData.append('breed', form.value.breed)
  if (imageFile.value) formData.append('image', imageFile.value)

  try {
    if (isEditing.value) {
      await animalStore.updateAnimal(editId.value, formData) 
    } else {
      await animalStore.addAnimal(formData) 
    }
    
    showModal.value = false
    Swal.fire({
      icon: 'success',
      title: isEditing.value ? 'อัปเดตข้อมูลสำเร็จ!' : 'เพิ่มสัตว์ตัวใหม่สำเร็จ!',
      showConfirmButton: false,
      timer: 1500
    })
    
    animalStore.fetchAnimals(animalStore.pagination.current_page, searchQuery.value)
  } catch (error) {
    let errorMsg = 'เกิดข้อผิดพลาดในการบันทึก กรุณาลองใหม่'
    if (error.response?.status === 422 && error.response.data?.code) {
      errorMsg = '❌ เบอร์หู (รหัสประจำตัว) นี้มีในระบบแล้ว กรุณาระบุเบอร์ใหม่!'
    }
    Swal.fire({ icon: 'error', title: 'ข้อมูลไม่ถูกต้อง', text: errorMsg, confirmButtonColor: '#d33' })
  }
}
</script>