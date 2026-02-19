import { createRouter, createWebHistory } from '@ionic/vue-router'
import LoginPage from '@/views/LoginPage.vue'
import DashboardPage from '@/views/DashboardPage.vue'
import MenuPage from '@/views/MenuPage.vue'
import KategoriPage from '@/views/KategoriPage.vue'
import KasirPage from '@/views/KasirPage.vue'
import TransaksiPage from '@/views/TransaksiPage.vue' // ✅ Import TransaksiPage
import MejaPage from '@/views/MejaPage.vue'

const routes = [
  { path: '/', redirect: '/login' },
  { path: '/login', component: LoginPage },
  { path: '/dashboard', component: DashboardPage },
  { path: '/menu', component: MenuPage },
  { path: '/kategori', component: KategoriPage },
  { path: '/kasir', component: KasirPage },
  { path: '/meja', component: MejaPage },
  { path: '/transaksi', component: TransaksiPage } // ✅ Route TransaksiPage
]

export default createRouter({
  history: createWebHistory(import.meta.env.BASE_URL),
  routes
})