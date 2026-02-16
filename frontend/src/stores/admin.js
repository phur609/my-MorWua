import { defineStore } from 'pinia'
import axios from '../libs/axios'

export const useAdminStore = defineStore('admin', {
  state: () => ({
    stats: {},
    users: [], // เก็บรายชื่อผู้ใช้
    loading: false,
    error: null,
    allAnimals: [],
    allCases: [],
    loadingAnimals: false,
    loadingCases: false,
  }),

  actions: {
    /// 📊 โหลดตัวเลขสถิติ (รองรับการกรอง วัน/เดือน/ปี)
    async fetchStats(period = 'all') {
      this.loading = true
      try {
        // ส่ง query parameter ?period= ไปด้วย
        const response = await axios.get(`/admin/stats?period=${period}`)
        this.stats = response.data
      } catch (error) {
        console.error(error)
      } finally {
        this.loading = false
      }
    },

    // 👥 โหลดรายชื่อผู้ใช้งานทั้งหมด
    async fetchUsers() {
      this.loading = true
      try {
        const response = await axios.get('/admin/users')
        this.users = response.data
      } catch (error) {
        console.error(error)
      } finally {
        this.loading = false
      }
    },

    // ➕ แอดมินเพิ่มสัตวแพทย์
    async createVet(formData) {
      try {
        const response = await axios.post('/admin/users/vet', formData)
        // ดันรายชื่อหมอคนใหม่ขึ้นไปไว้บนสุดของตารางทันที
        this.users.unshift(response.data.user)
        return true
      } catch (error) {
        throw error
      }
    },

    // ✏️ แก้ไขข้อมูลผู้ใช้
    async updateUser(id, formData) {
      try {
        const response = await axios.put(`/admin/users/${id}`, formData)
        
        // ค้นหาผู้ใช้ที่ถูกแก้ แล้วอัปเดตข้อมูลในตารางหน้าเว็บให้เปลี่ยนตามทันที
        const index = this.users.findIndex(u => u.id === id)
        if (index !== -1) {
          this.users[index] = response.data.user
        }
        return true
      } catch (error) {
        throw error
      }
    },

    // 🗑️ ลบผู้ใช้งาน
    async deleteUser(id) {
      try {
        await axios.delete(`/admin/users/${id}`)
        // พอลบเสร็จ ให้กรองคนนั้นออกจาก Array หน้าเว็บจะได้อัปเดตทันที
        this.users = this.users.filter(user => user.id !== id)
        return true
      } catch (error) {
        throw error
      }
    },
    async fetchAllAnimals() {
      this.loadingAnimals = true
      try {
        const response = await axios.get('/admin/animals')
        this.allAnimals = response.data
      } catch (error) {
        console.error('Failed to fetch animals', error)
      } finally {
        this.loadingAnimals = false
      }
    },

    async fetchAllCases() {
      this.loadingCases = true
      try {
        const response = await axios.get('/admin/cases')
        this.allCases = response.data
      } catch (error) {
        console.error('Failed to fetch cases', error)
      } finally {
        this.loadingCases = false
      }
    },
  }
})