<template>
  <div class="min-h-screen bg-gray-50 pb-20 font-sans">
    
    <Navbar />

    <main class="max-w-xl mx-auto py-8 px-4">
      <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">
        
        <div class="bg-indigo-50 px-6 py-8 text-center border-b border-indigo-100 relative">
          <button @click="$router.go(-1)" class="absolute top-4 left-4 hover:bg-indigo-200 text-indigo-700 p-2 rounded-full transition">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
          </button>

          <div class="w-24 h-24 bg-indigo-200 rounded-full mx-auto flex items-center justify-center text-4xl text-indigo-600 mb-3 shadow-inner">
            {{ authStore.user?.name?.charAt(0).toUpperCase() || '👤' }}
          </div>
          <h2 class="text-2xl font-bold text-gray-900">{{ authStore.user?.name }}</h2>
          <p class="text-indigo-600 font-medium">{{ authStore.user?.email }}</p>
          <span class="inline-block mt-2 px-3 py-1 bg-white rounded-full text-xs font-bold text-gray-500 border shadow-sm">
            บทบาท: {{ getRoleName(authStore.user?.role) }}
          </span>
        </div>

        <form @submit.prevent="handleUpdate" class="p-6 space-y-5">
          
          <div class="bg-yellow-50 border-l-4 border-yellow-400 p-3 rounded text-sm text-yellow-800 mb-4">
            คุณสามารถแก้ไขข้อมูลส่วนตัว รวมถึงรหัสผ่านได้ที่นี่ (หากไม่ต้องการเปลี่ยนรหัสผ่าน ให้เว้นว่างไว้)
          </div>

          <div class="space-y-4">
            <h3 class="text-lg font-bold text-gray-800 border-b pb-2">ข้อมูลผู้ใช้งาน</h3>
            <div>
              <label class="block text-sm font-medium text-gray-700">ชื่อ-นามสกุล <span class="text-red-500">*</span></label>
              <input v-model="form.name" type="text" required class="mt-1 block w-full rounded-lg border-gray-300 p-2.5 focus:ring-indigo-500 bg-gray-50">
            </div>
            <div>
              <label class="block text-sm font-medium text-gray-700">อีเมล (ไม่สามารถแก้ไขได้)</label>
              <input :value="authStore.user?.email" type="email" disabled class="mt-1 block w-full rounded-lg border-gray-300 p-2.5 bg-gray-200 text-gray-500 cursor-not-allowed">
            </div>
            <div>
              <label class="block text-sm font-medium text-gray-700">ตั้งรหัสผ่านใหม่ <span class="text-gray-400 text-xs">(ปล่อยว่างถ้าไม่เปลี่ยน)</span></label>
              <input v-model="form.password" type="password" minlength="6" placeholder="รหัสผ่านใหม่ (อย่างน้อย 6 ตัวอักษร)" class="mt-1 block w-full rounded-lg border-gray-300 p-2.5 focus:ring-indigo-500 bg-gray-50">
            </div>
          </div>

          <div v-if="authStore.user?.role === 'owner'" class="space-y-4 pt-4 mt-4 border-t border-gray-100">
            <h3 class="text-lg font-bold text-gray-800 border-b pb-2">ข้อมูลฟาร์ม</h3>
            <div>
              <label class="block text-sm font-medium text-gray-700">ชื่อฟาร์ม <span class="text-red-500">*</span></label>
              <input v-model="form.farm_name" type="text" required class="mt-1 block w-full rounded-lg border-gray-300 p-2.5 focus:ring-indigo-500 bg-gray-50">
            </div>
            <div>
              <label class="block text-sm font-medium text-gray-700">ที่อยู่ / พิกัดฟาร์ม</label>
              <textarea v-model="form.address" rows="3" class="mt-1 block w-full rounded-lg border-gray-300 p-2.5 focus:ring-indigo-500 bg-gray-50" placeholder="บ้านเลขที่, หมู่, ตำบล, อำเภอ, จังหวัด"></textarea>
            </div>
          </div>

          <div v-if="authStore.user?.role === 'vet'" class="space-y-4 pt-4 mt-4 border-t border-gray-100">
            <h3 class="text-lg font-bold text-gray-800 border-b pb-2">ข้อมูลสัตวแพทย์</h3>
            <div>
              <label class="block text-sm font-medium text-gray-700">เลขที่ใบอนุญาต (ไม่สามารถแก้ไขได้)</label>
              <input :value="authStore.user?.veterinarian?.license_number" type="text" disabled class="mt-1 block w-full rounded-lg border-gray-300 p-2.5 bg-gray-200 text-gray-500 cursor-not-allowed">
            </div>
          </div>

          <div class="pt-4 mt-6 border-t border-gray-100 flex gap-3">
            <button type="submit" :disabled="authStore.loading" class="flex-1 bg-indigo-600 text-white font-bold py-3 rounded-xl shadow-md hover:bg-indigo-700 transition flex justify-center items-center gap-2">
              <span v-if="authStore.loading" class="animate-spin h-5 w-5 border-2 border-white border-t-transparent rounded-full"></span>
              {{ authStore.loading ? 'กำลังบันทึก...' : '💾 บันทึกการเปลี่ยนแปลง' }}
            </button>
          </div>

        </form>
      </div>
    </main>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import Navbar from '../components/Navbar.vue' // ✅ Import Navbar เข้ามาใช้งาน
import { useAuthStore } from '../stores/auth'
import Swal from 'sweetalert2'

const authStore = useAuthStore()

const form = ref({
  name: '',
  password: '',
  farm_name: '',
  address: ''
})

onMounted(async () => {
  await authStore.fetchUser()
  // ดึงข้อมูลเดิมมาใส่ฟอร์ม
  form.value.name = authStore.user?.name || ''
  if (authStore.user?.role === 'owner' && authStore.user?.owner) {
    form.value.farm_name = authStore.user.owner.farm_name || ''
    form.value.address = authStore.user.owner.address || ''
  }
})

const getRoleName = (role) => {
  const roles = { 'admin': 'ผู้ดูแลระบบ', 'owner': 'เกษตรกร', 'vet': 'สัตวแพทย์' }
  return roles[role] || role
}

const handleUpdate = async () => {
  try {
    await authStore.updateProfile(form.value)
    form.value.password = '' // เคลียร์ช่องรหัสผ่านหลังบันทึกเสร็จ
    
    Swal.fire({
      icon: 'success',
      title: 'อัปเดตข้อมูลสำเร็จ!',
      text: 'ข้อมูลส่วนตัวของคุณได้รับการบันทึกแล้ว',
      showConfirmButton: false,
      timer: 2000
    })
  } catch (error) {
    Swal.fire('เกิดข้อผิดพลาด', 'ไม่สามารถบันทึกข้อมูลได้ กรุณาตรวจสอบข้อมูลอีกครั้ง', 'error')
  }
}
</script>