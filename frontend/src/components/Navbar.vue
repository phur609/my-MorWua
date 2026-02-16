<template>
  <nav class="bg-white/90 backdrop-blur-md border-b border-gray-200 sticky top-0 z-50 transition-all shadow-sm font-sans">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="flex justify-between items-center h-20">

        <div @click="router.push('/dashboard')" class="flex items-center gap-3 cursor-pointer group">
          
          <div class="bg-gradient-to-br from-emerald-400 to-green-500 text-white p-2.5 rounded-xl shadow-md transform group-hover:scale-105 transition duration-300">
            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 6C7 4 5 4 5 4s-1 2 1 3M16 6c1-2 3-2 3-2s1 2-1 3" />
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 10C4 10 3 13 3 13s2.5 1 4-1M17 10c3 0 4 3 4 3s-2.5 1-4-1" />
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 14V9a5 5 0 0110 0v5" />
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 14s-1 0-1.5 1.5C5 17 5 19 8 20h8c3-1 3-3 2.5-4.5C18 14 17 14 17 14" />
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M10 17h.01M14 17h.01" />
            </svg>
          </div>
          <div class="hidden sm:block">
            <h1 class="text-xl font-extrabold text-gray-800 tracking-tight group-hover:text-green-600 transition">
              MorWua <span class="text-emerald-500"></span>
            </h1>
            <p class="text-[11px] font-bold text-gray-500 mt-0.5 tracking-wide">ระบบจัดการรักษาโค กระบือ </p>
          </div>
        </div>

        <div class="flex items-center gap-3">

          <button v-if="route.path !== '/dashboard'" @click="router.push('/dashboard')" class="hidden md:flex items-center gap-1.5 text-gray-600 hover:text-emerald-700 hover:bg-emerald-50 px-3 py-2 rounded-lg text-sm font-bold transition border border-transparent hover:border-emerald-100">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
            หน้าหลัก
          </button>

          <div @click="router.push('/profile')" class="flex items-center gap-3 bg-gray-50 border border-gray-200 p-1.5 pr-4 rounded-full shadow-sm hover:shadow-md hover:border-emerald-200 transition cursor-pointer ml-1">
            <div class="h-9 w-9 rounded-full flex items-center justify-center text-white font-bold text-sm shadow-inner"
                 :class="{'bg-blue-600': authStore.isAdmin, 'bg-emerald-500': authStore.isOwner, 'bg-purple-600': authStore.isVet}">
              {{ authStore.user?.name?.charAt(0).toUpperCase() || 'U' }}
            </div>
            <div class="hidden lg:block text-left">
              <p class="text-sm font-bold text-gray-800 leading-none mb-0.5">{{ authStore.user?.name || 'กำลังโหลด...' }}</p>
              <div class="flex items-center gap-1.5">
                <span class="h-1.5 w-1.5 rounded-full" :class="{'bg-blue-500': authStore.isAdmin, 'bg-emerald-500': authStore.isOwner, 'bg-purple-500': authStore.isVet}"></span>
                <p class="text-[11px] font-bold text-gray-500 leading-none">{{ roleName }}</p>
              </div>
            </div>
          </div>

          <div class="hidden sm:block w-px h-8 bg-gray-200 mx-1"></div>

          <div class="flex items-center gap-2">
            <button @click="router.push('/profile')" class="flex items-center gap-1.5 px-3 py-2 text-gray-600 hover:text-emerald-700 hover:bg-emerald-50 rounded-xl transition border border-gray-200 hover:border-emerald-200 bg-white shadow-sm font-bold text-sm">
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
              <span class="hidden md:inline">ตั้งค่า</span>
            </button>
            
            <button @click="handleLogout" class="flex items-center gap-1.5 px-3 py-2 text-red-600 hover:text-white hover:bg-red-600 rounded-xl transition border border-red-200 bg-red-50 shadow-sm font-bold text-sm group">
              <svg class="w-5 h-5 group-hover:translate-x-1 transition transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
              <span class="hidden md:inline">ออกจากระบบ</span>
            </button>
          </div>

        </div>
      </div>
    </div>
  </nav>
</template>

<script setup>
import { computed } from 'vue'
import { useAuthStore } from '../stores/auth'
import { useRouter, useRoute } from 'vue-router'

const authStore = useAuthStore()
const router = useRouter()
const route = useRoute()

// แสดงผล Role เป็นภาษาไทยให้เข้าใจง่าย
const roleName = computed(() => {
  if (authStore.isAdmin) return 'ผู้ดูแลระบบ (Admin)'
  if (authStore.isOwner) return 'เกษตรกร (Owner)'
  if (authStore.isVet) return 'สัตวแพทย์ (Vet)'
  return 'ผู้ใช้งาน'
})

const handleLogout = async () => {
  await authStore.logout()
  router.push('/login')
}
</script>