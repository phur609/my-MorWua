import { createApp } from 'vue'
import { createPinia } from 'pinia' // ✅ เพิ่ม
import router from './router'       // ✅ เพิ่ม

import './style.css'
import App from './App.vue'

const app = createApp(App)

app.use(createPinia()) // ✅ ใช้งาน Pinia
app.use(router)        // ✅ ใช้งาน Router

app.mount('#app')