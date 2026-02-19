<template>
  <ion-page>
    <ion-header>
      <ion-toolbar class="dashboard-toolbar">
        <ion-title>
          <span class="toolbar-title">
            <ion-icon :icon="homeOutline" class="title-icon"></ion-icon>
            Dashboard
          </span>
        </ion-title>
        <ion-buttons slot="end">
          <ion-button @click="refreshStats" class="refresh-btn">
            <ion-icon :icon="refreshOutline"></ion-icon>
          </ion-button>
          <ion-button @click="logout">
            <ion-icon :icon="logOutOutline"></ion-icon>
          </ion-button>
        </ion-buttons>
      </ion-toolbar>
    </ion-header>

    <ion-content class="dashboard-content">

      <!-- Welcome Section -->
      <div class="welcome-section">
        <div class="welcome-text">
          <p class="welcome-sub">Selamat Datang 👋</p>
          <h1 class="welcome-name">{{ userName }}</h1>
          <p class="welcome-date">{{ todayLabel }}</p>
        </div>
        <div class="welcome-logo">
          <ion-icon :icon="restaurantOutline"></ion-icon>
        </div>
      </div>

      <!-- Stats Bar -->
      <div class="stats-bar">
        <div class="stat-item" @click="goToTransaksiTab('riwayat')">
          <div class="stat-icon-wrap orange">
            <ion-icon :icon="receiptOutline"></ion-icon>
          </div>
          <div class="stat-body">
            <span class="stat-number" :class="{ 'loading-num': loadingStats }">
              {{ loadingStats ? '—' : stats.totalTransaksiHariIni }}
            </span>
            <span class="stat-label">Transaksi Hari Ini</span>
          </div>
        </div>

        <div class="stat-divider"></div>

        <div class="stat-item" @click="goToTransaksiTab('riwayat')">
          <div class="stat-icon-wrap green">
            <ion-icon :icon="cashOutline"></ion-icon>
          </div>
          <div class="stat-body">
            <span class="stat-number small" :class="{ 'loading-num': loadingStats }">
              {{ loadingStats ? '—' : formatShortRp(stats.pendapatanHariIni) }}
            </span>
            <span class="stat-label">Pendapatan Hari Ini</span>
          </div>
        </div>

        <div class="stat-divider"></div>

        <div class="stat-item">
          <div class="stat-icon-wrap red">
            <ion-icon :icon="timeOutline"></ion-icon>
          </div>
          <div class="stat-body">
            <span class="stat-number" :class="{ 'loading-num': loadingStats }">
              {{ loadingStats ? '—' : stats.pendingCount }}
            </span>
            <span class="stat-label">Pending</span>
          </div>
        </div>

        <div class="stat-divider"></div>

        <div class="stat-item">
          <div class="stat-icon-wrap blue">
            <ion-icon :icon="gridOutline"></ion-icon>
          </div>
          <div class="stat-body">
            <span class="stat-number" :class="{ 'loading-num': loadingStats }">
              {{ loadingStats ? '—' : stats.mejaKosong }}
            </span>
            <span class="stat-label">Meja Kosong</span>
          </div>
        </div>
      </div>

      <!-- Menu Grid -->
      <div class="dashboard-grid">

        <ion-card @click="navigateTo('/kasir')" class="dashboard-card">
          <ion-card-content>
            <div class="card-icon-wrap orange">
              <ion-icon :icon="storefrontOutline" class="card-icon"></ion-icon>
            </div>
            <h3>Menu Kasir</h3>
            <p>Lihat daftar menu restoran</p>
          </ion-card-content>
        </ion-card>

        <ion-card @click="navigateTo('/transaksi')" class="dashboard-card highlight">
          <ion-card-content>
            <div class="card-icon-wrap green">
              <ion-icon :icon="cartOutline" class="card-icon"></ion-icon>
            </div>
            <h3>Transaksi</h3>
            <p>Buat pesanan baru</p>
            <div v-if="stats.pendingCount > 0" class="pending-dot">
              {{ stats.pendingCount }}
            </div>
          </ion-card-content>
        </ion-card>

        <ion-card @click="navigateTo('/meja')" class="dashboard-card">
          <ion-card-content>
            <div class="card-icon-wrap blue">
              <ion-icon :icon="businessOutline" class="card-icon"></ion-icon>
            </div>
            <h3>Pilih Meja</h3>
            <p>Lihat & pilih meja</p>
            <div v-if="stats.mejaKosong > 0" class="avail-tag">
              {{ stats.mejaKosong }} tersedia
            </div>
          </ion-card-content>
        </ion-card>

        <ion-card @click="navigateTo('/menu')" class="dashboard-card">
          <ion-card-content>
            <div class="card-icon-wrap rust">
              <ion-icon :icon="restaurantOutline" class="card-icon"></ion-icon>
            </div>
            <h3>Kelola Menu</h3>
            <p>Tambah & edit menu</p>
          </ion-card-content>
        </ion-card>

        <ion-card @click="navigateTo('/kategori')" class="dashboard-card">
          <ion-card-content>
            <div class="card-icon-wrap purple">
              <ion-icon :icon="pricetagOutline" class="card-icon"></ion-icon>
            </div>
            <h3>Kategori</h3>
            <p>Kelola kategori menu</p>
          </ion-card-content>
        </ion-card>

      </div>

      <!-- Recent Transactions -->
      <div class="recent-section">
        <div class="recent-header">
          <h2 class="recent-title">Transaksi Terbaru</h2>
          <button class="see-all-btn" @click="goToTransaksiTab('riwayat')">
            Lihat Semua
            <ion-icon :icon="chevronForwardOutline"></ion-icon>
          </button>
        </div>

        <div v-if="loadingStats" class="recent-list">
          <div v-for="n in 3" :key="n" class="recent-sk">
            <div class="sk-circle"></div>
            <div class="sk-body">
              <div class="sk-line w60"></div>
              <div class="sk-line w40"></div>
            </div>
            <div class="sk-right">
              <div class="sk-line w50"></div>
            </div>
          </div>
        </div>

        <div v-else-if="recentTransaksi.length === 0" class="recent-empty">
          <ion-icon :icon="receiptOutline"></ion-icon>
          <p>Belum ada transaksi hari ini</p>
        </div>

        <div v-else class="recent-list">
          <div
            v-for="trx in recentTransaksi"
            :key="trx.id_tranksaksi"
            class="recent-row"
            @click="navigateTo('/transaksi')"
          >
            <div :class="['recent-dot', `dot-${trx.status?.toLowerCase()}`]">
              <ion-icon :icon="getStatusIcon(trx.status)"></ion-icon>
            </div>
            <div class="recent-info">
              <span class="recent-name">{{ trx.nama_kostumer }}</span>
              <span class="recent-sub">Meja {{ trx.no_meja || trx.id_meja }} · {{ formatTime(trx.tanggal_tranksaksi) }}</span>
            </div>
            <div class="recent-right">
              <span class="recent-total">{{ trx.total_bayar }}</span>
              <span :class="['recent-status', `st-${trx.status?.toLowerCase()}`]">{{ trx.status }}</span>
            </div>
          </div>
        </div>
      </div>

    </ion-content>
  </ion-page>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue';
import { useRouter } from 'vue-router';
import axios from 'axios';
import {
  IonPage, IonHeader, IonToolbar, IonTitle, IonContent,
  IonButtons, IonButton, IonIcon, IonCard, IonCardContent,
  alertController
} from '@ionic/vue';
import {
  homeOutline, logOutOutline, storefrontOutline, cartOutline,
  restaurantOutline, gridOutline, receiptOutline, cashOutline,
  refreshOutline, timeOutline, checkmarkCircle, closeCircle,
  businessOutline, pricetagOutline, chevronForwardOutline
} from 'ionicons/icons';

const router = useRouter();
const userName = ref('');
const loadingStats = ref(true);

const stats = ref({
  totalTransaksiHariIni: 0,
  pendapatanHariIni: 0,
  pendingCount: 0,
  mejaKosong: 0
});

const recentTransaksi = ref([]);

const todayLabel = computed(() => {
  return new Date().toLocaleDateString('id-ID', {
    weekday: 'long', day: 'numeric', month: 'long', year: 'numeric'
  });
});

const formatShortRp = (val) => {
  if (!val) return 'Rp 0';
  if (val >= 1_000_000) return `Rp ${(val / 1_000_000).toFixed(1)}jt`;
  if (val >= 1_000) return `Rp ${(val / 1_000).toFixed(0)}rb`;
  return `Rp ${val}`;
};

const formatTime = (dateStr) => {
  if (!dateStr) return '-';
  try {
    return new Date(dateStr).toLocaleDateString('id-ID', { day: '2-digit', month: 'short' });
  } catch { return dateStr; }
};

const getStatusIcon = (status) => {
  if (status === 'Selesai') return checkmarkCircle;
  if (status === 'Batal') return closeCircle;
  return timeOutline;
};

const navigateTo = (path) => router.push(path);

const goToTransaksiTab = (tab) => {
  router.push({ path: '/transaksi', query: { tab } });
};

const refreshStats = async () => {
  loadingStats.value = true;
  await loadStats();
};

const loadStats = async () => {
  try {
    const today = new Date().toISOString().split('T')[0];

    const [trxRes, mejaRes] = await Promise.all([
      axios.get('http://localhost/api-resto/transaksi.php'),
      axios.get('http://localhost/api-resto/meja.php')
    ]);

    if (trxRes.data.status === 'success') {
      const all = trxRes.data.data;
      const todayTrx = all.filter(t => t.tanggal_tranksaksi === today);

      stats.value.totalTransaksiHariIni = todayTrx.length;
      stats.value.pendapatanHariIni = todayTrx
        .filter(t => t.status === 'Selesai')
        .reduce((sum, t) => {
          const n = parseInt((t.total_bayar || '').toString().replace(/\D/g, ''), 10) || 0;
          return sum + n;
        }, 0);
      stats.value.pendingCount = all.filter(t => t.status === 'Pending').length;

      // Recent 5
      recentTransaksi.value = all.slice(0, 5);
    }

    if (mejaRes.data.status === 'success') {
      stats.value.mejaKosong = mejaRes.data.data.filter(m => m.status === 'Kosong').length;
    }
  } catch (err) {
    console.error('Gagal load stats:', err);
  } finally {
    loadingStats.value = false;
  }
};

const logout = async () => {
  const alert = await alertController.create({
    header: 'Konfirmasi Logout',
    message: 'Apakah Anda yakin ingin keluar?',
    buttons: [
      { text: 'Batal', role: 'cancel' },
      {
        text: 'Ya, Keluar',
        handler: () => {
          localStorage.removeItem('user');
          router.replace('/login');
        }
      }
    ]
  });
  await alert.present();
};

onMounted(() => {
  const user = JSON.parse(localStorage.getItem('user') || '{}');
  if (!user.id_user && !user.id) { router.replace('/login'); return; }
  userName.value = user.username || user.nama_karyawan || 'Kasir';
  loadStats();
});
</script>

<style scoped>
/* ================================================================
   WESTERN FAST FOOD THEME — Dashboard
   ================================================================ */

.dashboard-toolbar {
  --background: #B94A00;
  --color: #ffffff;
}

.toolbar-title {
  display: flex;
  align-items: center;
  gap: 8px;
  font-family: 'Georgia', serif;
  font-weight: 700;
  font-size: 17px;
}

.title-icon { font-size: 22px; color: #FFD580; }
.refresh-btn { color: #FFD580; }

.dashboard-content { --background: #FFF8F2; }

/* ── Welcome ── */
.welcome-section {
  background: linear-gradient(135deg, #B94A00 0%, #E8520A 60%, #FF6B1A 100%);
  padding: 28px 20px;
  display: flex;
  align-items: center;
  justify-content: space-between;
  border-bottom: 4px solid #FF6B1A;
}

.welcome-sub {
  font-size: 13px;
  color: rgba(255,255,255,0.8);
  margin: 0 0 4px;
  font-weight: 600;
}

.welcome-name {
  font-size: 26px;
  font-weight: 800;
  color: #FFD580;
  margin: 0 0 6px;
  font-family: 'Georgia', serif;
  text-shadow: 0 2px 4px rgba(0,0,0,0.25);
}

.welcome-date {
  font-size: 12px;
  color: rgba(255,255,255,0.7);
  margin: 0;
}

.welcome-logo {
  font-size: 52px;
  color: rgba(255,213,128,0.25);
}

/* ── Stats Bar ── */
.stats-bar {
  display: flex;
  align-items: center;
  background: #ffffff;
  border-bottom: 2px solid #f0d5c0;
  padding: 14px 8px;
  gap: 4px;
  overflow-x: auto;
  scrollbar-width: none;
}
.stats-bar::-webkit-scrollbar { display: none; }

.stat-item {
  flex: 1;
  min-width: 80px;
  display: flex;
  align-items: center;
  gap: 8px;
  padding: 4px 6px;
  border-radius: 10px;
  cursor: pointer;
  transition: background 0.2s;
}

.stat-item:hover { background: #FFF0E6; }

.stat-icon-wrap {
  width: 34px;
  height: 34px;
  border-radius: 10px;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 18px;
  flex-shrink: 0;
}

.stat-icon-wrap.orange { background: rgba(232,82,10,0.12); color: #E8520A; }
.stat-icon-wrap.green  { background: rgba(30,138,76,0.12); color: #1E8A4C; }
.stat-icon-wrap.red    { background: rgba(192,57,43,0.1);  color: #C0392B; }
.stat-icon-wrap.blue   { background: rgba(33,97,190,0.12); color: #2161BE; }

.stat-body {
  display: flex;
  flex-direction: column;
  gap: 1px;
  min-width: 0;
}

.stat-number {
  font-size: 18px;
  font-weight: 800;
  color: #3D1C00;
  font-family: 'Georgia', serif;
  line-height: 1;
  white-space: nowrap;
}

.stat-number.small { font-size: 14px; }

.stat-number.loading-num {
  color: #e0c0a0;
  animation: pulse 1.4s ease-in-out infinite;
}

.stat-label {
  font-size: 9px;
  color: #C4845A;
  text-transform: uppercase;
  letter-spacing: 0.5px;
  font-weight: 600;
  white-space: nowrap;
}

.stat-divider {
  width: 1px;
  height: 36px;
  background: #f0d5c0;
  flex-shrink: 0;
  margin: 0 2px;
}

/* ── Dashboard Grid ── */
.dashboard-grid {
  display: grid;
  grid-template-columns: repeat(2, 1fr);
  gap: 12px;
  padding: 16px;
}

@media (min-width: 600px) {
  .dashboard-grid { grid-template-columns: repeat(3, 1fr); }
}

.dashboard-card {
  cursor: pointer;
  transition: all 0.25s ease;
  border: 2px solid #f0d5c0;
  border-radius: 16px;
  box-shadow: 0 2px 8px rgba(185,74,0,0.06);
  margin: 0;
  position: relative;
  overflow: visible;
  animation: cardIn 0.4s ease both;
}

@keyframes cardIn {
  from { opacity: 0; transform: translateY(14px); }
  to { opacity: 1; transform: translateY(0); }
}

.dashboard-card:nth-child(1) { animation-delay: 0.05s; }
.dashboard-card:nth-child(2) { animation-delay: 0.1s; }
.dashboard-card:nth-child(3) { animation-delay: 0.15s; }
.dashboard-card:nth-child(4) { animation-delay: 0.2s; }
.dashboard-card:nth-child(5) { animation-delay: 0.25s; }

.dashboard-card:hover {
  transform: translateY(-6px);
  box-shadow: 0 12px 28px rgba(185,74,0,0.16);
  border-color: #E8520A;
}

.dashboard-card.highlight {
  border-color: #1E8A4C;
  border-width: 2.5px;
}

.dashboard-card.highlight:hover {
  border-color: #157A3F;
  box-shadow: 0 12px 28px rgba(30,138,76,0.18);
}

.dashboard-card ion-card-content {
  text-align: center;
  padding: 20px 14px;
}

.card-icon-wrap {
  width: 52px;
  height: 52px;
  border-radius: 14px;
  display: flex;
  align-items: center;
  justify-content: center;
  margin: 0 auto 10px;
  transition: transform 0.25s;
}

.dashboard-card:hover .card-icon-wrap { transform: scale(1.1); }

.card-icon-wrap.orange { background: rgba(232,82,10,0.12); }
.card-icon-wrap.green  { background: rgba(30,138,76,0.12); }
.card-icon-wrap.blue   { background: rgba(33,97,190,0.12); }
.card-icon-wrap.rust   { background: rgba(185,74,0,0.1); }
.card-icon-wrap.purple { background: rgba(100,60,180,0.1); }

.card-icon {
  font-size: 28px;
}

.card-icon-wrap.orange .card-icon { color: #E8520A; }
.card-icon-wrap.green  .card-icon { color: #1E8A4C; }
.card-icon-wrap.blue   .card-icon { color: #2161BE; }
.card-icon-wrap.rust   .card-icon { color: #B94A00; }
.card-icon-wrap.purple .card-icon { color: #6C3CB4; }

.dashboard-card h3 {
  font-size: 15px;
  font-weight: 800;
  color: #3D1C00;
  margin: 0 0 4px;
  font-family: 'Georgia', serif;
}

.dashboard-card p {
  font-size: 11px;
  color: #7A3B10;
  margin: 0;
  line-height: 1.4;
}

/* Pending badge & avail tag */
.pending-dot {
  position: absolute;
  top: -6px;
  right: -6px;
  width: 22px;
  height: 22px;
  border-radius: 50%;
  background: #C0392B;
  color: #fff;
  font-size: 11px;
  font-weight: 800;
  display: flex;
  align-items: center;
  justify-content: center;
  box-shadow: 0 2px 6px rgba(192,57,43,0.4);
  animation: ping 2s ease-in-out infinite;
}

@keyframes ping {
  0%, 100% { box-shadow: 0 0 0 0 rgba(192,57,43,0.4); }
  50% { box-shadow: 0 0 0 6px rgba(192,57,43,0); }
}

.avail-tag {
  display: inline-block;
  margin-top: 6px;
  font-size: 9px;
  font-weight: 800;
  color: #2161BE;
  background: rgba(33,97,190,0.1);
  padding: 2px 8px;
  border-radius: 10px;
  letter-spacing: 0.4px;
  text-transform: uppercase;
}

/* ── Recent Transactions ── */
.recent-section {
  padding: 16px;
  padding-bottom: 32px;
}

.recent-header {
  display: flex;
  align-items: center;
  justify-content: space-between;
  margin-bottom: 12px;
}

.recent-title {
  font-size: 17px;
  font-weight: 800;
  color: #3D1C00;
  margin: 0;
  font-family: 'Georgia', serif;
}

.see-all-btn {
  display: flex;
  align-items: center;
  gap: 3px;
  font-size: 12px;
  font-weight: 700;
  color: #E8520A;
  background: none;
  border: none;
  cursor: pointer;
  font-family: 'Georgia', serif;
  padding: 0;
}

/* Skeleton */
.recent-list { display: flex; flex-direction: column; gap: 8px; }

.recent-sk {
  display: flex;
  align-items: center;
  gap: 10px;
  background: #fff;
  border-radius: 12px;
  padding: 12px;
  border: 1.5px solid #f0d5c0;
  animation: pulse 1.4s ease-in-out infinite;
}

.sk-circle {
  width: 36px;
  height: 36px;
  border-radius: 50%;
  background: #fce5d4;
  flex-shrink: 0;
}

.sk-body { flex: 1; display: flex; flex-direction: column; gap: 6px; }
.sk-right { width: 60px; display: flex; flex-direction: column; gap: 6px; }

.sk-line {
  height: 10px;
  border-radius: 5px;
  background: #fce5d4;
}
.sk-line.w40 { width: 40%; }
.sk-line.w50 { width: 50%; }
.sk-line.w60 { width: 60%; }

@keyframes pulse {
  0%, 100% { opacity: 1; }
  50% { opacity: 0.55; }
}

/* Empty */
.recent-empty {
  display: flex;
  flex-direction: column;
  align-items: center;
  gap: 8px;
  padding: 32px 20px;
  color: #C4845A;
  text-align: center;
}
.recent-empty ion-icon { font-size: 40px; opacity: 0.35; }
.recent-empty p { margin: 0; font-size: 13px; }

/* Recent Row */
.recent-row {
  display: flex;
  align-items: center;
  gap: 12px;
  background: #ffffff;
  border-radius: 12px;
  padding: 12px;
  border: 1.5px solid #f0d0b0;
  border-left: 4px solid #E8520A;
  cursor: pointer;
  transition: all 0.2s;
  animation: fadeIn 0.3s ease both;
}

@keyframes fadeIn {
  from { opacity: 0; transform: translateX(-8px); }
  to { opacity: 1; transform: translateX(0); }
}

.recent-row:hover {
  transform: translateX(4px);
  box-shadow: 0 4px 14px rgba(185,74,0,0.1);
}

.recent-dot {
  width: 36px;
  height: 36px;
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 18px;
  flex-shrink: 0;
}

.dot-pending  { background: rgba(212,160,23,0.15); color: #9A6800; }
.dot-selesai  { background: rgba(30,138,76,0.12); color: #1E8A4C; }
.dot-batal    { background: rgba(192,57,43,0.1); color: #C0392B; }

.recent-info {
  flex: 1;
  min-width: 0;
  display: flex;
  flex-direction: column;
  gap: 2px;
}

.recent-name {
  font-size: 13px;
  font-weight: 700;
  color: #3D1C00;
  font-family: 'Georgia', serif;
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
}

.recent-sub {
  font-size: 11px;
  color: #C4845A;
}

.recent-right {
  display: flex;
  flex-direction: column;
  align-items: flex-end;
  gap: 4px;
  flex-shrink: 0;
}

.recent-total {
  font-size: 13px;
  font-weight: 800;
  color: #B94A00;
  font-family: 'Georgia', serif;
}

.recent-status {
  font-size: 9px;
  font-weight: 800;
  padding: 2px 7px;
  border-radius: 10px;
  text-transform: uppercase;
  letter-spacing: 0.5px;
}

.st-pending  { background: rgba(212,160,23,0.15); color: #9A6800; }
.st-selesai  { background: rgba(30,138,76,0.12); color: #1E8A4C; }
.st-batal    { background: rgba(192,57,43,0.1); color: #C0392B; }
</style>