import { defineStore } from 'pinia'
import axios from '../libs/axios'

export const useAnimalStore = defineStore('animal', {
  state: () => ({
    animals: [],
    pagination: {}, // เก็บข้อมูลหน้า (หน้าปัจจุบัน, หน้าทั้งหมด)
    loading: false,
    error: null
  }),

  actions: {
    // 📋 ดึงข้อมูล + ค้นหา + แบ่งหน้า
    async fetchAnimals(page = 1, search = '') {
      this.loading = true
      try {
        const response = await axios.get(`/animals?page=${page}&search=${search}`)
        this.animals = response.data.data // ข้อมูลวัวจะอยู่ใน .data
        this.pagination = {
          current_page: response.data.current_page,
          last_page: response.data.last_page,
          total: response.data.total
        }
      } catch (error) {
        this.error = 'ไม่สามารถโหลดข้อมูลสัตว์ได้'
        console.error(error)
      } finally {
        this.loading = false
      }
    },

    // ➕ เพิ่มสัตว์ใหม่
    async addAnimal(formData) {
      this.loading = true
      try {
        await axios.post('/animals', formData, {
          headers: { 'Content-Type': 'multipart/form-data' }
        })
        return true
      } catch (error) {
        throw error // โยน Error ไปให้หน้า View จัดการ
      } finally {
        this.loading = false
      }
    },

    // 🗑️ ลบสัตว์
    async deleteAnimal(id) {
      try {
        await axios.delete(`/animals/${id}`)
        return true
      } catch (error) {
        throw error
      }
    },
    
    // ✏️ แก้ไขข้อมูลสัตว์
    async updateAnimal(id, formData) {
      this.loading = true
      try {
        // Laravel ต้องการ _method=PUT เมื่อส่งไฟล์ด้วย FormData
        formData.append('_method', 'PUT') 
        await axios.post(`/animals/${id}`, formData, {
          headers: { 'Content-Type': 'multipart/form-data' }
        })
        return true
      } catch (error) {
        throw error
      } finally {
        this.loading = false
      }
    },
  }
  
})