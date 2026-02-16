import axios from 'axios'

const axiosInstance = axios.create({
  baseURL: 'http://127.0.0.1:8000/api', // ชี้ไปที่ Laravel Backend
  headers: {
    'Content-Type': 'application/json',
    'Accept': 'application/json'
  }
})

// 🔓 Interceptor: แนบ Token ไปกับทุก Request ถ้ามี
axiosInstance.interceptors.request.use(config => {
  const token = localStorage.getItem('token')
  if (token) {
    config.headers.Authorization = `Bearer ${token}`
  }
  return config
})

export default axiosInstance