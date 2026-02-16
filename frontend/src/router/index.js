import { createRouter, createWebHistory } from 'vue-router'
import LoginView from '../views/LoginView.vue'
import RegisterView from '../views/RegisterView.vue'
import DashboardView from '../views/DashboardView.vue'
import AnimalListView from '../views/AnimalListView.vue'
import ReportSickView from '../views/ReportSickView.vue' // 
import TreatmentHistoryView from '../views/TreatmentHistoryView.vue' // 
import ProfileView from '../views/ProfileView.vue'
import ManageUsersView from '../views/ManageUsersView.vue' // 
import VetHistoryView from '../views/VetHistoryView.vue' //ประวัติหมอ
import AdminAnimalsView from '../views/AdminAnimalsView.vue'
import AdminCasesView from '../views/AdminCasesView.vue'

const routes = [
  {
    path: '/login',
    name: 'login',
    component: LoginView
  },
  {
    path: '/register',
    name: 'register',
    component: RegisterView
  },
  {
    path: '/dashboard',
    name: 'dashboard',
    component: DashboardView,
    meta: { requiresAuth: true }
  },
  {
    path: '/animals',
    name: 'animals',
    component: AnimalListView,
    meta: { requiresAuth: true }
  },
  {
    path: '/report-sick', // ✅ 2. เพิ่ม Route แจ้งป่วย
    name: 'report-sick',
    component: ReportSickView,
    meta: { requiresAuth: true }
  },
  {
    path: '/',
    redirect: '/dashboard'
  },
  {
    path: '/history',
    name: 'history',
    component: TreatmentHistoryView,
    meta: { requiresAuth: true }
  },
  
  {
    path: '/profile',
    name: 'profile',
    component: ProfileView,
    meta: { requiresAuth: true }
  },
  {
    path: '/manage-users',
    name: 'manage-users',
    component: ManageUsersView,
    meta: { requiresAuth: true }
  },
  {
    path: '/vet-history',
    name: 'vet-history',
    component: VetHistoryView,
    meta: { requiresAuth: true }
  },
  {
      path: '/admin-animals',
      name: 'admin-animals',
      component: AdminAnimalsView,
      meta: { requiresAuth: true }
    },
    {
      path: '/admin-cases',
      name: 'admin-cases',
      component: AdminCasesView,
      meta: { requiresAuth: true }
    },
]

const router = createRouter({
  history: createWebHistory(),
  routes
})

// Navigation Guard (ตรวจสอบสิทธิ์)
router.beforeEach((to, from, next) => {
  const token = localStorage.getItem('token')
  
  if (to.meta.requiresAuth && !token) {
    next('/login')
  } else if ((to.name === 'login' || to.name === 'register') && token) {
    next('/dashboard')
  } else {
    next()
  }
})

export default router