import { defineStore } from 'pinia'
import axios from '../libs/axios'

export const useCaseStore = defineStore('case', {
  state: () => ({
    loading: false,
    error: null,
    cases: [],        // สำหรับเจ้าของฟาร์ม (ประวัติ)
    pendingCases: [], // สำหรับหมอ (งานรอ)
    myTasks: [],       // สำหรับหมอ (งานที่กำลังทำ)
    vetHistory: [], //
  }),

  actions: {
    // ----------------------------
    // 🚜 ส่วนของเกษตรกร (Owner)
    // ----------------------------
    async createCase(formData) {
      this.loading = true
      try {
        await axios.post('/cases', formData, {
          headers: { 'Content-Type': 'multipart/form-data' }
        })
      } catch (error) {
        throw error
      } finally {
        this.loading = false
      }
    },

    async fetchMyCases() {
      this.loading = true
      try {
        const response = await axios.get('/my-cases')
        this.cases = response.data
      } catch (error) {
        console.error(error)
      } finally {
        this.loading = false
      }
    },

    // ----------------------------
    // 🩺 ส่วนของสัตวแพทย์ (Vet)
    // ----------------------------
    
    // 1. ดึงงานที่รอหมอ
    async fetchPendingCases() {
      this.loading = true
      try {
        const response = await axios.get('/vet/pending-cases')
        this.pendingCases = response.data
      } catch (error) {
        console.error(error)
      } finally {
        this.loading = false
      }
    },

    // 2. ดึงงานที่หมอกำลังทำ
    async fetchMyTasks() {
      this.loading = true
      try {
        const response = await axios.get('/vet/my-tasks')
        this.myTasks = response.data
      } catch (error) {
        console.error(error)
      } finally {
        this.loading = false
      }
    },

    // 3. กดรับงาน
    async acceptCase(id) {
      this.loading = true
      try {
        await axios.post(`/vet/accept/${id}`)
        // โหลดข้อมูลใหม่ทันที
        await this.fetchPendingCases()
        await this.fetchMyTasks()
      } catch (error) {
        throw error
      } finally {
        this.loading = false
      }
    },

    // 4. บันทึกผลรักษา (ปิดงาน)
    async finishCase(id, data) {
      this.loading = true
      try {
        await axios.post(`/vet/finish/${id}`, data)
        await this.fetchMyTasks() // อัปเดตรายการ
      } catch (error) {
        throw error
      } finally {
        this.loading = false
      }
    },
    // ✅ ดึงประวัติของสัตวแพทย์
    async fetchVetHistory() {
      this.loading = true
      try {
        const response = await axios.get('/vet/history')
        this.vetHistory = response.data
      } catch (error) {
        console.error('Error fetching vet history:', error)
      } finally {
        this.loading = false
      }
    },
  }
})