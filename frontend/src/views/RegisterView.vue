<template>
  <div class="min-h-screen flex items-center justify-center bg-gray-50 py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-md w-full space-y-8 bg-white p-10 rounded-2xl shadow-xl border-t-4 border-indigo-600">
      
      <div class="text-center">
        <h2 class="mt-6 text-3xl font-extrabold text-gray-900 leading-tight">
          ลงทะเบียนเกษตรกร
        </h2>
        <p class="mt-2 text-sm text-gray-600">
          สมัครสมาชิกเพื่อเริ่มต้นจัดการฟาร์มและสุขภาพสัตว์ของคุณ
        </p>
      </div>

      <form class="mt-8 space-y-5" @submit.prevent="handleRegister">
        
        <div>
          <label for="name" class="sr-only">ชื่อ-นามสกุล</label>
          <div class="relative rounded-md shadow-sm">
            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
              <svg class="h-5 w-5 text-gray-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd" />
              </svg>
            </div>
            <input id="name" v-model="form.name" type="text" required class="focus:ring-indigo-500 focus:border-indigo-500 block w-full pl-10 sm:text-sm border-gray-300 rounded-md py-3" placeholder="ชื่อ-นามสกุล" />
          </div>
        </div>

        <div>
          <label for="email-address" class="sr-only">อีเมล (Gmail)</label>
          <div class="relative rounded-md shadow-sm">
            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
              <svg class="h-5 w-5 text-gray-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                <path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z" />
                <path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z" />
              </svg>
            </div>
            <input id="email-address" v-model="form.email" type="email" autocomplete="email" required class="focus:ring-indigo-500 focus:border-indigo-500 block w-full pl-10 sm:text-sm border-gray-300 rounded-md py-3" placeholder="อีเมล (Gmail)" />
          </div>
        </div>

        <div>
          <label for="password" class="sr-only">รหัสผ่าน</label>
          <div class="relative rounded-md shadow-sm">
            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
              <svg class="h-5 w-5 text-gray-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                <path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd" />
              </svg>
            </div>
            <input id="password" v-model="form.password" type="password" autocomplete="new-password" required class="focus:ring-indigo-500 focus:border-indigo-500 block w-full pl-10 sm:text-sm border-gray-300 rounded-md py-3" placeholder="รหัสผ่าน (ขั้นต่ำ 6 ตัวอักษร)" />
          </div>
        </div>

        <div>
          <label for="farm_name" class="sr-only">ชื่อฟาร์ม</label>
          <div class="relative rounded-md shadow-sm">
            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
              <svg class="h-5 w-5 text-indigo-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
              </svg>
            </div>
            <input id="farm_name" v-model="form.farm_name" type="text" required class="focus:ring-indigo-500 focus:border-indigo-500 block w-full pl-10 sm:text-sm border-indigo-300 bg-indigo-50 rounded-md py-3 text-indigo-900 placeholder-indigo-400 font-medium" placeholder="ชื่อฟาร์มของคุณ (เช่น ฟาร์มโชคชัย)" />
          </div>
        </div>

        <div>
          <label for="address" class="sr-only">ที่อยู่ฟาร์ม</label>
          <div class="relative rounded-md shadow-sm">
             <div class="absolute top-3 left-0 pl-3 flex items-center pointer-events-none">
              <svg class="h-5 w-5 text-gray-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                <path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd" />
              </svg>
            </div>
            <textarea id="address" v-model="form.address" rows="3" class="focus:ring-indigo-500 focus:border-indigo-500 block w-full pl-10 sm:text-sm border-gray-300 rounded-md py-3" placeholder="ที่อยู่ฟาร์ม (ถ้ามี)"></textarea>
          </div>
        </div>

        <div v-if="errorMessage" class="rounded-md bg-red-50 p-4 border border-red-200">
          <div class="flex">
            <div class="flex-shrink-0">
              <svg class="h-5 w-5 text-red-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
              </svg>
            </div>
            <div class="ml-3">
              <h3 class="text-sm font-medium text-red-800">
                มีข้อผิดพลาดเกิดขึ้น
              </h3>
              <div class="mt-2 text-sm text-red-700">
                <p>{{ errorMessage }}</p>
              </div>
            </div>
          </div>
        </div>

        <div>
          <button type="submit" :disabled="isLoading" class="group relative w-full flex justify-center py-3 px-4 border border-transparent text-base font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 disabled:bg-indigo-400 transition duration-150 ease-in-out shadow-sm">
            <span class="absolute left-0 inset-y-0 flex items-center pl-3">
              <svg v-if="!isLoading" class="h-5 w-5 text-indigo-300 group-hover:text-indigo-200 transition ease-in-out duration-150" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                <path d="M8 9a3 3 0 100-6 3 3 0 000 6zM8 11a6 6 0 016 6H2a6 6 0 016-6zM16 7a1 1 0 10-2 0v1h-1a1 1 0 100 2h1v1a1 1 0 102 0v-1h1a1 1 0 100-2h-1V7z" />
              </svg>
              <svg v-else class="animate-spin h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
              </svg>
            </span>
            <span v-if="isLoading">กำลังสร้างบัญชี...</span>
            <span v-else>สมัครสมาชิก</span>
          </button>
        </div>

        <div class="text-center text-sm text-gray-600 pt-4 border-t border-gray-100">
          มีบัญชีอยู่แล้ว? 
          <router-link to="/login" class="font-semibold text-indigo-600 hover:text-indigo-500 transition duration-150 ease-in-out">
            เข้าสู่ระบบที่นี่
          </router-link>
        </div>
      </form>
    </div>
  </div>
</template>

<script setup>
// (ส่วน Script เหมือนเดิมทุกประการครับ ไม่ต้องแก้)
import { ref } from 'vue'
import { useAuthStore } from '../stores/auth'
import { useRouter } from 'vue-router'

const authStore = useAuthStore()
const router = useRouter()

const isLoading = ref(false)
const errorMessage = ref('')

const form = ref({
  name: '',
  email: '',
  password: '',
  farm_name: '',
  address: ''
})

const handleRegister = async () => {
  isLoading.value = true
  errorMessage.value = ''

  try {
    const success = await authStore.register(form.value)
    if (success) {
      router.push('/dashboard')
    }
  } catch (error) {
    console.error('Registration Error:', error)
    
    if (error.response?.data) {
      const errors = error.response.data
      if (errors.email) {
        errorMessage.value = errors.email[0]
      } else if (errors.farm_name) {
        errorMessage.value = 'กรุณาระบุชื่อฟาร์มให้ถูกต้อง'
      } else if (errors.password) {
        errorMessage.value = 'รหัสผ่านต้องมีอย่างน้อย 6 ตัวอักษร'
      } else {
        errorMessage.value = 'ข้อมูลไม่ถูกต้อง กรุณาตรวจสอบอีกครั้ง'
      }
    } else {
      errorMessage.value = 'ไม่สามารถเชื่อมต่อกับเซิร์ฟเวอร์ได้'
    }
  } finally {
    isLoading.value = false
  }
}
</script>