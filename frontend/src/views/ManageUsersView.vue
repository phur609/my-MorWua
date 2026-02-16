<template>
  <div class="min-h-screen bg-gray-50 pb-20 font-sans">
    
    <Navbar />

    <main class="max-w-7xl mx-auto py-8 px-4">
      
      <div class="bg-white p-4 rounded-2xl shadow-sm border border-gray-200 mb-6 flex flex-col md:flex-row gap-4 items-center justify-between">
        
        <div class="flex items-center gap-3 w-full md:w-auto">
          <div class="bg-blue-100 p-2 rounded-lg text-blue-600">👥</div>
          <h2 class="text-xl font-bold text-gray-800 whitespace-nowrap">จัดการสมาชิก</h2>
        </div>

        <div class="relative w-full md:flex-1">
          <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
            <svg class="h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" /></svg>
          </div>
          <input v-model="searchQuery" type="text" placeholder="ค้นหา ชื่อ, อีเมล, ฟาร์ม, ใบอนุญาต..." class="pl-10 block w-full rounded-xl border-gray-300 bg-gray-50 p-2.5 focus:ring-blue-500 focus:border-blue-500 transition shadow-inner">
        </div>

        <div class="w-full md:w-auto flex items-center gap-3">
          <select v-model="filterRole" class="block w-full md:w-48 rounded-xl border-gray-300 bg-gray-50 p-2.5 focus:ring-blue-500 focus:border-blue-500 transition shadow-inner font-medium text-gray-700">
            <option value="">-- ทุกประเภท --</option>
            <option value="owner">🚜 เกษตรกร (Owner)</option>
            <option value="vet">🩺 สัตวแพทย์ (Vet)</option>
          </select>
          
          <button @click="showAddVetModal = true" class="bg-green-500 hover:bg-green-600 text-white px-4 py-2.5 rounded-xl font-bold shadow-sm transition flex items-center gap-2 text-sm whitespace-nowrap">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
            เพิ่มสัตวแพทย์
          </button>
        </div>
        
      </div>

      <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">
        
        <div v-if="adminStore.loading" class="text-center py-20">
          <div class="animate-spin rounded-full h-10 w-10 border-b-2 border-blue-600 mx-auto"></div>
          <p class="mt-4 text-gray-500 font-medium">กำลังโหลดรายชื่อผู้ใช้งาน...</p>
        </div>

        <div v-else class="overflow-x-auto">
          <table class="w-full text-left border-collapse">
            <thead>
              <tr class="bg-gray-100 text-gray-700 text-sm uppercase tracking-wider">
                <th class="p-4 font-bold border-b">ชื่อ-นามสกุล / อีเมล</th>
                <th class="p-4 font-bold border-b text-center">บทบาท (Role)</th>
                <th class="p-4 font-bold border-b">ข้อมูลเพิ่มเติม (ฟาร์ม/ใบอนุญาต)</th>
                <th class="p-4 font-bold border-b text-center">จัดการ</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
              
              <tr v-if="filteredUsers.length === 0">
                <td colspan="4" class="p-16 text-center text-gray-500">
                  <span class="text-5xl block mb-4">📭</span>
                  ไม่พบข้อมูลสมาชิกที่คุณค้นหา
                  <button v-if="searchQuery || filterRole" @click="searchQuery = ''; filterRole = ''" class="block mx-auto mt-2 text-blue-600 font-bold hover:underline">
                    ล้างการค้นหา
                  </button>
                </td>
              </tr>

              <tr v-for="user in filteredUsers" :key="user.id" class="hover:bg-blue-50 transition duration-150">
                <td class="p-4">
                  <div class="font-bold text-gray-900 text-lg">{{ user.name }}</div>
                  <div class="text-sm text-gray-500 flex items-center gap-1 mt-1">📧 {{ user.email }}</div>
                </td>
                <td class="p-4 text-center">
                  <span v-if="user.role === 'owner'" class="px-3 py-1 bg-green-100 text-green-800 rounded-full text-sm font-bold border border-green-200">🚜 เกษตรกร</span>
                  <span v-if="user.role === 'vet'" class="px-3 py-1 bg-purple-100 text-purple-800 rounded-full text-sm font-bold border border-purple-200">🩺 สัตวแพทย์</span>
                </td>
                <td class="p-4 text-sm text-gray-700">
                  <div v-if="user.role === 'owner'">
                    <p><span class="font-bold">📍 ฟาร์ม:</span> {{ user.owner?.farm_name || 'ไม่ระบุ' }}</p>
                    <p class="text-xs text-gray-500 mt-1">{{ user.owner?.address || '-' }}</p>
                  </div>
                  <div v-if="user.role === 'vet'">
                    <p><span class="font-bold">📝 ใบอนุญาต:</span> <span class="font-mono text-blue-600 bg-blue-50 px-1 rounded">{{ user.veterinarian?.license_number || 'ไม่ระบุ' }}</span></p>
                  </div>
                </td>
                <td class="p-4 text-center">
                  <div class="flex items-center justify-center gap-2">
                    <button @click="openEditModal(user)" class="bg-yellow-50 text-yellow-600 hover:bg-yellow-500 hover:text-white border border-yellow-200 p-2 rounded-lg transition shadow-sm" title="แก้ไขข้อมูล">
                      <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                    </button>
                    <button @click="confirmDelete(user)" class="bg-red-50 text-red-600 hover:bg-red-600 hover:text-white border border-red-200 p-2 rounded-lg transition shadow-sm" title="เตะออกจากระบบ">
                      <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                    </button>
                  </div>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </main>

    <div v-if="showAddVetModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50 px-4">
      <div class="bg-white rounded-2xl shadow-xl w-full max-w-md overflow-hidden transform transition-all">
        <div class="px-6 py-4 bg-purple-50 border-b border-purple-100 flex justify-between items-center">
          <h3 class="font-bold text-purple-900 flex items-center gap-2">🩺 ลงทะเบียนสัตวแพทย์ใหม่</h3>
          <button @click="showAddVetModal = false" class="text-gray-400 hover:text-gray-600 font-bold text-xl">&times;</button>
        </div>
        <form @submit.prevent="submitAddVet" class="p-6 space-y-4">
          <div><label class="block text-sm font-medium text-gray-700">ชื่อ-นามสกุล <span class="text-red-500">*</span></label><input v-model="vetForm.name" type="text" required class="mt-1 block w-full rounded-lg border-gray-300 p-2 bg-gray-50 focus:ring-purple-500"></div>
          <div><label class="block text-sm font-medium text-gray-700">อีเมล <span class="text-red-500">*</span></label><input v-model="vetForm.email" type="email" required class="mt-1 block w-full rounded-lg border-gray-300 p-2 bg-gray-50 focus:ring-purple-500"></div>
          <div><label class="block text-sm font-medium text-gray-700">เลขที่ใบอนุญาต <span class="text-red-500">*</span></label><input v-model="vetForm.license_number" type="text" required class="mt-1 block w-full rounded-lg border-gray-300 p-2 bg-gray-50 focus:ring-purple-500"></div>
          <div><label class="block text-sm font-medium text-gray-700">รหัสผ่านชั่วคราว <span class="text-red-500">*</span></label><input v-model="vetForm.password" type="password" minlength="6" required class="mt-1 block w-full rounded-lg border-gray-300 p-2 bg-gray-50 focus:ring-purple-500"></div>
          <div class="mt-6 flex gap-3 pt-2">
            <button type="button" @click="showAddVetModal = false" class="flex-1 bg-gray-100 text-gray-700 py-2 rounded-lg font-medium hover:bg-gray-200">ยกเลิก</button>
            <button type="submit" :disabled="isSubmitting" class="flex-1 bg-purple-600 text-white py-2 rounded-lg font-bold hover:bg-purple-700 shadow-md">บันทึกข้อมูล</button>
          </div>
        </form>
      </div>
    </div>

    <div v-if="showEditModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50 px-4">
      <div class="bg-white rounded-2xl shadow-xl w-full max-w-md overflow-hidden transform transition-all">
        <div class="px-6 py-4 bg-yellow-50 border-b border-yellow-100 flex justify-between items-center">
          <h3 class="font-bold text-yellow-900 flex items-center gap-2">✏️ แก้ไขข้อมูลสมาชิก</h3>
          <button @click="showEditModal = false" class="text-gray-400 hover:text-gray-600 font-bold text-xl">&times;</button>
        </div>
        <form @submit.prevent="submitEditUser" class="p-6 space-y-4 max-h-[80vh] overflow-y-auto">
          <div><label class="block text-sm font-medium text-gray-700">ชื่อ-นามสกุล <span class="text-red-500">*</span></label><input v-model="editForm.name" type="text" required class="mt-1 block w-full rounded-lg border-gray-300 p-2 bg-gray-50 focus:ring-yellow-500"></div>
          <div><label class="block text-sm font-medium text-gray-700">อีเมล <span class="text-red-500">*</span></label><input v-model="editForm.email" type="email" required class="mt-1 block w-full rounded-lg border-gray-300 p-2 bg-gray-50 focus:ring-yellow-500"></div>
          
          <div>
            <label class="block text-sm font-medium text-gray-700">ตั้งรหัสผ่านใหม่ <span class="text-xs text-gray-500 font-normal">(ปล่อยว่างไว้หากไม่ต้องการเปลี่ยน)</span></label>
            <input v-model="editForm.password" type="password" minlength="6" placeholder="ขั้นต่ำ 6 ตัวอักษร" class="mt-1 block w-full rounded-lg border-gray-300 p-2 bg-gray-50 focus:ring-yellow-500">
          </div>

          <div v-if="editForm.role === 'owner'" class="space-y-4 border-t pt-4 border-gray-100">
            <div><label class="block text-sm font-medium text-gray-700">ชื่อฟาร์ม</label><input v-model="editForm.farm_name" type="text" class="mt-1 block w-full rounded-lg border-gray-300 p-2 bg-gray-50 focus:ring-yellow-500"></div>
            <div><label class="block text-sm font-medium text-gray-700">ที่อยู่</label><input v-model="editForm.address" type="text" class="mt-1 block w-full rounded-lg border-gray-300 p-2 bg-gray-50 focus:ring-yellow-500"></div>
          </div>
          <div v-if="editForm.role === 'vet'" class="space-y-4 border-t pt-4 border-gray-100">
            <div><label class="block text-sm font-medium text-gray-700">เลขที่ใบอนุญาต <span class="text-red-500">*</span></label><input v-model="editForm.license_number" type="text" required class="mt-1 block w-full rounded-lg border-gray-300 p-2 bg-gray-50 focus:ring-yellow-500"></div>
          </div>

          <div class="mt-6 flex gap-3 pt-2">
            <button type="button" @click="showEditModal = false" class="flex-1 bg-gray-100 text-gray-700 py-2 rounded-lg font-medium hover:bg-gray-200">ยกเลิก</button>
            <button type="submit" :disabled="isSubmitting" class="flex-1 bg-yellow-500 text-white py-2 rounded-lg font-bold hover:bg-yellow-600 shadow-md">บันทึกการแก้ไข</button>
          </div>
        </form>
      </div>
    </div>

  </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue'
// ✅ Import Navbar เข้ามาใช้งาน
import Navbar from '../components/Navbar.vue'
import { useAdminStore } from '../stores/admin'
import { useRoute } from 'vue-router' 
import Swal from 'sweetalert2'

const adminStore = useAdminStore()
const route = useRoute() 
const showAddVetModal = ref(false)
const showEditModal = ref(false)
const isSubmitting = ref(false)

const searchQuery = ref('')
const filterRole = ref('')

const vetForm = ref({ name: '', email: '', license_number: '', password: '' })
const editForm = ref({ id: '', name: '', email: '', role: '', farm_name: '', address: '', license_number: '', password: '' })

onMounted(() => {
  adminStore.fetchUsers()
  if (route.query.role) {
    filterRole.value = route.query.role 
  }
})

const filteredUsers = computed(() => {
  if (!adminStore.users) return []
  
  return adminStore.users.filter(user => {
    const query = searchQuery.value.toLowerCase()
    const matchSearch = 
      (user.name || '').toLowerCase().includes(query) ||
      (user.email || '').toLowerCase().includes(query) ||
      (user.owner?.farm_name || '').toLowerCase().includes(query) ||
      (user.veterinarian?.license_number || '').toLowerCase().includes(query)

    const matchFilter = filterRole.value === '' || user.role === filterRole.value

    return matchSearch && matchFilter
  })
})

const openEditModal = (user) => {
  editForm.value = {
    id: user.id,
    name: user.name,
    email: user.email,
    role: user.role,
    farm_name: user.owner?.farm_name || '',
    address: user.owner?.address || '',
    license_number: user.veterinarian?.license_number || '',
    password: ''
  }
  showEditModal.value = true
}

const submitEditUser = async () => {
  isSubmitting.value = true
  try {
    await adminStore.updateUser(editForm.value.id, editForm.value)
    showEditModal.value = false
    Swal.fire({ icon: 'success', title: 'อัปเดตข้อมูลสำเร็จ!', showConfirmButton: false, timer: 1500 })
  } catch (error) {
    let errorMsg = 'เกิดข้อผิดพลาดในการอัปเดต'
    if (error.response?.status === 422) errorMsg = 'อีเมลนี้ถูกใช้งานแล้ว หรือข้อมูลสั้นเกินไป'
    Swal.fire('ข้อผิดพลาด', errorMsg, 'error')
  } finally {
    isSubmitting.value = false
  }
}

const submitAddVet = async () => {
  isSubmitting.value = true
  try {
    await adminStore.createVet(vetForm.value)
    showAddVetModal.value = false
    vetForm.value = { name: '', email: '', license_number: '', password: '' }
    Swal.fire({ icon: 'success', title: 'เพิ่มบัญชีสำเร็จ!', text: 'สัตวแพทย์สามารถใช้อีเมลนี้ล็อกอินได้ทันที', showConfirmButton: false, timer: 2000 })
  } catch (error) {
    let errorMsg = 'เกิดข้อผิดพลาด กรุณาลองใหม่'
    if (error.response?.status === 422) errorMsg = 'อีเมลนี้มีผู้ใช้งานในระบบแล้ว'
    Swal.fire('ข้อมูลไม่ถูกต้อง', errorMsg, 'error')
  } finally {
    isSubmitting.value = false
  }
}

const confirmDelete = async (user) => {
  const result = await Swal.fire({
    title: 'ยืนยันการแบน/ลบบัญชี?',
    html: `คุณต้องการลบบัญชีของ <b>${user.name}</b> ใช่หรือไม่?<br><span class="text-sm text-red-500">ลบแล้วจะไม่สามารถกู้ข้อมูลฟาร์ม/สัตว์คืนได้!</span>`,
    icon: 'warning',
    showCancelButton: true,
    confirmButtonColor: '#d33',
    cancelButtonColor: '#6b7280',
    confirmButtonText: '🚨 ยืนยันการลบ',
    cancelButtonText: 'ยกเลิก'
  })

  if (result.isConfirmed) {
    try {
      await adminStore.deleteUser(user.id)
      Swal.fire({ icon: 'success', title: 'ลบบัญชีสำเร็จ!', showConfirmButton: false, timer: 1500 })
    } catch (error) {
      Swal.fire('เกิดข้อผิดพลาด', error.response?.data?.error || 'ไม่สามารถลบบัญชีได้', 'error')
    }
  }
}
</script>