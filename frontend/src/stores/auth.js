import { defineStore } from 'pinia'
import axios from '../libs/axios' // ตรวจสอบว่า path นี้ถูกต้องตามโปรเจกต์ของคุณ

export const useAuthStore = defineStore('auth', {
  state: () => ({
    user: null,
    token: localStorage.getItem('token') || null,
    role: null // เก็บ Role เพื่อใช้ตรวจสอบสิทธิ์
  }),

  getters: {
    isAuthenticated: (state) => !!state.token,
    isAdmin: (state) => state.role === 'admin',
    isOwner: (state) => state.role === 'owner',
    isVet: (state) => state.role === 'vet'
  },

  actions: {
    // 🟢 LOGIN
    async login(email, password) {
      try {
        const response = await axios.post('/auth/login', { email, password })
        const { access_token, user } = response.data
        
        this.token = access_token
        this.user = user
        this.role = user.role
        
        localStorage.setItem('token', access_token)
        return true
      } catch (error) {
        throw error
      }
    },

    // 🔵 REGISTER (ส่วนที่ขาดหายไป)
    async register(userData) {
      try {
        const response = await axios.post('/auth/register', userData)
        const { access_token, user } = response.data
        
        this.token = access_token
        this.user = user
        this.role = user.role
        
        localStorage.setItem('token', access_token)
        return true
      } catch (error) {
        throw error
      }
    },

    // 👤 GET USER (ดึงข้อมูลผู้ใช้ปัจจุบัน)
    async fetchUser() {
      try {
        if (!this.token) return
        const response = await axios.post('/auth/me')
        this.user = response.data
        this.role = response.data.role
      } catch (error) {
        this.logout()
      }
    },

    // 🚪 LOGOUT
    async logout() {
      try {
        await axios.post('/auth/logout')
      } catch (error) {
        console.error(error)
      } finally {
        this.token = null
        this.user = null
        this.role = null
        localStorage.removeItem('token')
      }
    }
  },
  // (ฟังก์ชันอื่นๆ login, register, me, logout เดิม...)

    // 👤 อัปเดตโปรไฟล์
    async updateProfile(formData) {
      this.loading = true
      this.error = null
      try {
        const response = await axios.put('/profile', formData)
        this.user = response.data.user // อัปเดตข้อมูลผู้ใช้ในระบบให้เป็นค่าใหม่
        return true
      } catch (error) {
        this.error = error.response?.data || 'เกิดข้อผิดพลาดในการอัปเดตข้อมูล'
        throw error
      } finally {
        this.loading = false
      }
    }
})