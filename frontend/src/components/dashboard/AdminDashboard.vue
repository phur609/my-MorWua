<template>
  <div class="space-y-8 animate-fade-in-up font-sans">
        
    <div class="bg-gradient-to-r from-blue-700 to-indigo-800 rounded-3xl p-8 text-white shadow-xl relative overflow-hidden flex flex-col sm:flex-row justify-between items-start sm:items-center gap-6">
      <div class="relative z-10">
        <h2 class="text-3xl sm:text-4xl font-black tracking-tight">แผงควบคุมระบบ (Admin Panel)</h2>
        <p class="mt-2 text-blue-100 font-medium text-sm sm:text-base">ภาพรวมระบบ จัดการผู้ใช้งาน และวิเคราะห์สถิติการรักษาสัตว์</p>
      </div>
      <button @click="router.push('/manage-users')" class="relative z-10 bg-white text-blue-800 hover:bg-blue-50 px-6 py-3.5 rounded-xl font-bold shadow-lg transition flex items-center gap-2 transform hover:-translate-y-1">
        <span class="text-xl">👥</span> จัดการสมาชิกทั้งหมด
      </button>
      
      <div class="absolute -right-10 -bottom-10 opacity-10 text-[150px] pointer-events-none">⚙️</div>
    </div>

    <div v-if="adminStore.loading && !adminStore.stats.total_users" class="text-center py-20 bg-white rounded-3xl shadow-sm border border-gray-100">
      <div class="animate-spin rounded-full h-12 w-12 border-b-4 border-blue-600 mx-auto"></div>
      <p class="mt-4 text-blue-600 font-bold">กำลังโหลดสถิติระบบ...</p>
    </div>
    
    <div v-else class="space-y-10">
      
      <section>
        <h3 class="text-xl font-extrabold text-gray-800 mb-4 flex items-center gap-2 pl-2">
          <span class="bg-blue-100 text-blue-600 p-1.5 rounded-lg shadow-sm">👤</span> สถิติผู้ใช้งานในระบบ
        </h3>
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
          <div @click="router.push('/manage-users')" class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 hover:shadow-xl hover:border-blue-300 transition duration-300 cursor-pointer group relative overflow-hidden">
            <div class="absolute -right-6 -top-6 w-32 h-32 bg-blue-50 rounded-full group-hover:scale-150 transition duration-700 ease-in-out opacity-60"></div>
            <div class="relative z-10 flex items-center justify-between">
              <div>
                <p class="text-gray-500 text-xs font-bold uppercase tracking-widest mb-1">ผู้ใช้งานทั้งหมด</p>
                <h3 class="text-4xl font-black text-gray-800">{{ adminStore.stats.total_users }} <span class="text-sm font-bold text-gray-400">บัญชี</span></h3>
              </div>
              <div class="p-4 bg-blue-100 rounded-2xl text-blue-600 text-3xl group-hover:-translate-y-1 transition shadow-inner">👥</div>
            </div>
          </div>

          <div @click="router.push({ path: '/manage-users', query: { role: 'owner' } })" class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 hover:shadow-xl hover:border-green-300 transition duration-300 cursor-pointer group relative overflow-hidden">
            <div class="absolute -right-6 -top-6 w-32 h-32 bg-green-50 rounded-full group-hover:scale-150 transition duration-700 ease-in-out opacity-60"></div>
            <div class="relative z-10 flex items-center justify-between">
              <div>
                <p class="text-gray-500 text-xs font-bold uppercase tracking-widest mb-1">เกษตรกร</p>
                <h3 class="text-4xl font-black text-gray-800">{{ adminStore.stats.total_farms }} <span class="text-sm font-bold text-gray-400">ฟาร์ม</span></h3>
              </div>
              <div class="p-4 bg-green-100 rounded-2xl text-green-600 text-3xl group-hover:-translate-y-1 transition shadow-inner">🚜</div>
            </div>
          </div>

          <div @click="router.push({ path: '/manage-users', query: { role: 'vet' } })" class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 hover:shadow-xl hover:border-purple-300 transition duration-300 cursor-pointer group relative overflow-hidden">
            <div class="absolute -right-6 -top-6 w-32 h-32 bg-purple-50 rounded-full group-hover:scale-150 transition duration-700 ease-in-out opacity-60"></div>
            <div class="relative z-10 flex items-center justify-between">
              <div>
                <p class="text-gray-500 text-xs font-bold uppercase tracking-widest mb-1">สัตวแพทย์</p>
                <h3 class="text-4xl font-black text-gray-800">{{ adminStore.stats.total_vets }} <span class="text-sm font-bold text-gray-400">ท่าน</span></h3>
              </div>
              <div class="p-4 bg-purple-100 rounded-2xl text-purple-600 text-3xl group-hover:-translate-y-1 transition shadow-inner">🩺</div>
            </div>
          </div>
        </div>
      </section>

      <section>
        <h3 class="text-xl font-extrabold text-gray-800 mb-4 flex items-center gap-2 pl-2">
          <span class="bg-orange-100 text-orange-600 p-1.5 rounded-lg shadow-sm">🐄</span> ข้อมูลปศุสัตว์และการแจ้งป่วย
        </h3>
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
          <div @click="router.push('/admin-animals')" class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 hover:shadow-xl hover:border-yellow-400 transition duration-300 cursor-pointer group relative overflow-hidden">
            <div class="absolute -right-6 -top-6 w-32 h-32 bg-yellow-50 rounded-full group-hover:scale-150 transition duration-700 ease-in-out opacity-60"></div>
            <div class="relative z-10 flex items-center justify-between">
              <div>
                <p class="text-gray-500 text-xs font-bold uppercase tracking-widest mb-1">โค-กระบือ (ทั้งหมด)</p>
                <h3 class="text-4xl font-black text-gray-800">{{ adminStore.stats.total_animals }} <span class="text-sm font-bold text-gray-400">ตัว</span></h3>
              </div>
              <div class="p-4 bg-yellow-100 rounded-2xl text-yellow-600 text-3xl group-hover:-translate-y-1 transition shadow-inner">🐮</div>
            </div>
          </div>

          <div @click="router.push('/admin-cases')" class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 hover:shadow-xl hover:border-red-300 transition duration-300 cursor-pointer group relative overflow-hidden">
            <div class="absolute -right-6 -top-6 w-32 h-32 bg-red-50 rounded-full group-hover:scale-150 transition duration-700 ease-in-out opacity-60"></div>
            <div class="relative z-10 flex items-center justify-between">
              <div>
                <p class="text-gray-500 text-xs font-bold uppercase tracking-widest mb-1">การแจ้งป่วยทั้งหมด</p>
                <h3 class="text-4xl font-black text-gray-800">{{ adminStore.stats.total_cases }} <span class="text-sm font-bold text-gray-400">เคส</span></h3>
              </div>
              <div class="p-4 bg-red-100 rounded-2xl text-red-600 text-3xl group-hover:-translate-y-1 transition shadow-inner">🚨</div>
            </div>
          </div>

          <div @click="router.push({ path: '/admin-cases', query: { status: 'completed' } })" class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 hover:shadow-xl hover:border-teal-400 transition duration-300 cursor-pointer group relative overflow-hidden">
            <div class="absolute -right-6 -top-6 w-32 h-32 bg-teal-50 rounded-full group-hover:scale-150 transition duration-700 ease-in-out opacity-60"></div>
            <div class="relative z-10 flex items-center justify-between">
              <div>
                <p class="text-gray-500 text-xs font-bold uppercase tracking-widest mb-1">รักษาสำเร็จแล้ว</p>
                <h3 class="text-4xl font-black text-teal-600">{{ adminStore.stats.completed_cases }} <span class="text-sm font-bold text-teal-600/50">เคส</span></h3>
              </div>
              <div class="p-4 bg-teal-100 rounded-2xl text-teal-600 text-3xl group-hover:-translate-y-1 transition shadow-inner">✅</div>
            </div>
          </div>
        </div>
      </section>

      <section class="bg-white p-6 sm:p-10 rounded-3xl shadow-sm border border-gray-100">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-8 border-b border-gray-100 pb-6">
          
          <div>
            <h3 class="text-2xl font-black text-gray-800 flex items-center gap-3">
              <span class="bg-indigo-100 text-indigo-600 p-2.5 rounded-xl shadow-sm">📈</span> สถิติโรคที่พบในการรักษา
            </h3>
            <p class="text-sm font-medium mt-2 flex items-center gap-1.5">
              <span class="text-gray-500">ข้อมูลอ้างอิง:</span> 
              <span class="text-indigo-600 font-extrabold bg-indigo-50 px-2 py-0.5 rounded-md border border-indigo-100">{{ detailedDateText }}</span>
            </p>
          </div>
          
          <div class="flex items-center gap-3 bg-gray-50 p-1.5 rounded-xl border border-gray-200 shadow-inner w-full sm:w-auto">
            <span class="text-sm text-gray-500 font-bold pl-3 whitespace-nowrap">เลือกดู:</span>
            <select v-model="statPeriod" @change="fetchDataWithPeriod" class="bg-white border border-gray-200 text-indigo-700 text-sm font-bold rounded-lg focus:ring-indigo-500 focus:border-indigo-500 cursor-pointer py-2 px-3 shadow-sm w-full sm:w-auto transition hover:bg-indigo-50">
              <option value="all">ทั้งหมด (All Time)</option>
              <option value="day">วันนี้ (Today)</option>
              <option value="month">เดือนนี้ (This Month)</option>
              <option value="year">ปีนี้ (This Year)</option>
            </select>
          </div>
        </div>
        
        <div v-if="adminStore.loading" class="text-center py-16">
          <div class="animate-spin rounded-full h-10 w-10 border-b-4 border-indigo-600 mx-auto"></div>
          <p class="text-indigo-600 font-bold mt-4">กำลังประมวลผลข้อมูลสถิติ...</p>
        </div>

        <div v-else-if="!adminStore.stats.diseases || adminStore.stats.diseases.length === 0" class="text-center py-16 bg-gray-50 rounded-2xl border border-dashed border-gray-300">
          <span class="text-6xl mb-4 block opacity-40">📉</span>
          <p class="text-gray-500 font-bold text-lg">ยังไม่พบข้อมูลสถิติโรคในช่วงเวลานี้</p>
        </div>
        
        <div v-else class="w-full flex justify-center relative z-0 pb-4">
          <div class="w-full max-w-2xl">
            <VueApexCharts 
              type="donut" 
              height="400" 
              :options="chartOptions" 
              :series="chartSeries" 
            />
          </div>
        </div>
      </section>
      
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted, onUnmounted } from 'vue'
import { useRouter } from 'vue-router'
import { useAdminStore } from '../../stores/admin'
import VueApexCharts from 'vue3-apexcharts'

const adminStore = useAdminStore()
const router = useRouter()

const statPeriod = ref('all')
let refreshTimer = null 

onMounted(() => {
  adminStore.fetchStats(statPeriod.value) 
  refreshTimer = setInterval(() => {
    adminStore.fetchStats(statPeriod.value)
  }, 30000)
})

onUnmounted(() => {
  if (refreshTimer) clearInterval(refreshTimer)
})

const fetchDataWithPeriod = () => {
  adminStore.fetchStats(statPeriod.value)
}

const detailedDateText = computed(() => {
  const now = new Date()
  
  if (statPeriod.value === 'day') {
    return `วันนี้ (${now.toLocaleDateString('th-TH', { year: 'numeric', month: 'long', day: 'numeric' })})`
  }
  if (statPeriod.value === 'month') {
    return `ตลอดเดือน ${now.toLocaleDateString('th-TH', { month: 'long', year: 'numeric' })}`
  }
  if (statPeriod.value === 'year') {
    return `ตลอดปี พ.ศ. ${now.toLocaleDateString('th-TH', { year: 'numeric' })}`
  }
  
  return 'ตั้งแต่เริ่มระบบ (ทั้งหมด)'
})

// 📊 ข้อมูลสำหรับกราฟ (Donut ต้องการแค่ Array ตัวเลข)
const chartSeries = computed(() => {
  if (!adminStore.stats.diseases) return []
  return adminStore.stats.diseases.map(d => d.count)
})

// 🎨 ตั้งค่าการแสดงผลกราฟ Donut
const chartOptions = computed(() => {
  if (!adminStore.stats.diseases) return {}
  
  return {
    chart: {
      type: 'donut',
      fontFamily: 'inherit',
      animations: {
        enabled: true,
        easing: 'easeinout',
        speed: 800,
      }
    },
    // ใส่ชื่อโรคไว้ที่ labels
    labels: adminStore.stats.diseases.map(d => d.diagnosis), 
    colors: [
      '#4f46e5', '#059669', '#ea580c', '#db2777', 
      '#8b5cf6', '#0284c7', '#d97706', '#dc2626'
    ],
    plotOptions: {
      pie: {
        donut: {
          size: '70%', // ขนาดรูตรงกลาง
          labels: {
            show: true,
            name: {
              show: true,
              fontSize: '16px',
              fontWeight: 600,
              color: '#64748b'
            },
            value: {
              show: true,
              fontSize: '32px',
              fontWeight: 'bold',
              color: '#1e293b',
              formatter: function (val) {
                return val + " เคส"
              }
            },
            total: {
              show: true,
              showAlways: true,
              label: 'รวมทั้งหมด',
              fontSize: '18px',
              fontWeight: 'bold',
              color: '#475569',
              formatter: function (w) {
                // คำนวณยอดรวมทั้งหมดโชว์ตรงกลาง
                return w.globals.seriesTotals.reduce((a, b) => {
                  return a + b
                }, 0) + " เคส"
              }
            }
          }
        }
      }
    },
    dataLabels: {
      enabled: true,
      formatter: function (val) {
        return val.toFixed(1) + "%" // โชว์เป็นเปอร์เซ็นต์บนกราฟ
      },
      dropShadow: { enabled: true }
    },
    stroke: {
      show: true,
      colors: ['#ffffff'],
      width: 2 // มีเส้นขอบขาวกั้นระหว่างชิ้น
    },
    tooltip: {
      theme: 'light',
      y: { 
        formatter: function (val) { 
          return val + " เคส" 
        } 
      }
    },
    legend: {
      position: 'bottom', // เอาคำอธิบายมาไว้ด้านล่าง
      horizontalAlign: 'center',
      fontSize: '14px',
      fontWeight: 500,
      markers: {
        radius: 12 // จุดสีกลมๆ น่ารักๆ
      },
      itemMargin: {
        horizontal: 10,
        vertical: 5
      }
    }
  }
})
</script>

<style scoped>
.animate-fade-in-up { animation: fadeInUp 0.5s ease-out; }
@keyframes fadeInUp { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
</style>