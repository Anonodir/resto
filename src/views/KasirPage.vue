<template>
  <ion-page>
    <ion-header>
      <ion-toolbar class="kasir-toolbar">
        <ion-buttons slot="start">
          <ion-back-button default-href="/dashboard"></ion-back-button>
        </ion-buttons>
        <ion-title>
          <span class="toolbar-title">
            <ion-icon :icon="restaurantOutline" class="title-icon"></ion-icon>
            Daftar Menu
          </span>
        </ion-title>
        <ion-buttons slot="end">
          <ion-button @click="loadMenus" class="refresh-btn">
            <ion-icon :icon="refreshOutline"></ion-icon>
          </ion-button>
        </ion-buttons>
      </ion-toolbar>

      <!-- Search Bar -->
      <ion-toolbar class="filter-toolbar">
        <ion-searchbar
          v-model="searchQuery"
          placeholder="Cari nama menu atau deskripsi..."
          :debounce="300"
          class="custom-searchbar"
        ></ion-searchbar>
      </ion-toolbar>

      <!-- Kategori Tabs -->
      <ion-toolbar class="tabs-toolbar">
        <div class="category-scroll">
          <ion-chip
            :color="selectedKategori === null ? 'primary' : 'light'"
            :class="['category-chip', selectedKategori === null ? 'active' : '']"
            @click="selectKategori(null)"
          >Semua</ion-chip>
          <ion-chip
            v-for="kat in kategoriList"
            :key="kat.id_kategori"
            :color="selectedKategori === kat.id_kategori ? 'primary' : 'light'"
            :class="['category-chip', selectedKategori === kat.id_kategori ? 'active' : '']"
            @click="selectKategori(kat.id_kategori)"
          >{{ kat.nama_kategori }}</ion-chip>
        </div>
      </ion-toolbar>
    </ion-header>

    <ion-content class="kasir-content">

      <!-- Stats Bar -->
      <div class="stats-bar">
        <div class="stat-item">
          <span class="stat-number">{{ filteredMenus.length }}</span>
          <span class="stat-label">Menu</span>
        </div>
        <div class="stat-divider"></div>
        <div class="stat-item">
          <span class="stat-number">{{ menusAvailable }}</span>
          <span class="stat-label">Tersedia</span>
        </div>
        <div class="stat-divider"></div>
        <div class="stat-item">
          <span class="stat-number">{{ kategoriList.length }}</span>
          <span class="stat-label">Kategori</span>
        </div>
      </div>

      <!-- View Toggle -->
      <div class="view-toggle-bar">
        <div class="view-toggle">
          <button
            :class="['toggle-btn', viewMode === 'grid' ? 'active' : '']"
            @click="viewMode = 'grid'"
          >
            <ion-icon :icon="gridOutline"></ion-icon>
            Grid
          </button>
          <button
            :class="['toggle-btn', viewMode === 'list' ? 'active' : '']"
            @click="viewMode = 'list'"
          >
            <ion-icon :icon="listOutline"></ion-icon>
            List
          </button>
        </div>
        <div class="filter-tags">
          <button
            :class="['filter-tag', statusFilter === 'all' ? 'active' : '']"
            @click="statusFilter = 'all'"
          >Semua</button>
          <button
            :class="['filter-tag', statusFilter === 'available' ? 'active' : '']"
            @click="statusFilter = 'available'"
          >Tersedia</button>
          <button
            :class="['filter-tag', statusFilter === 'habis' ? 'active' : '']"
            @click="statusFilter = 'habis'"
          >Habis</button>
        </div>
      </div>

      <!-- Loading Skeleton -->
      <div v-if="isLoading" :class="viewMode === 'grid' ? 'menu-grid' : 'menu-list'">
        <div v-for="n in 6" :key="n" class="skeleton-card">
          <div class="skeleton-img"></div>
          <div class="skeleton-body">
            <div class="skeleton-line long"></div>
            <div class="skeleton-line short"></div>
            <div class="skeleton-line medium"></div>
          </div>
        </div>
      </div>

      <!-- Empty State -->
      <div v-else-if="filteredMenus.length === 0" class="empty-state">
        <div class="empty-icon">
          <ion-icon :icon="searchOutline"></ion-icon>
        </div>
        <h3>Menu tidak ditemukan</h3>
        <p>Coba ubah kata kunci pencarian atau filter kategori</p>
        <ion-button class="reset-btn" @click="resetFilter">Reset Filter</ion-button>
      </div>

      <!-- GRID VIEW -->
      <div v-else-if="viewMode === 'grid'" class="menu-grid">
        <div
          v-for="(item, index) in filteredMenus"
          :key="item.id_menu"
          class="menu-card"
          :class="{ 'unavailable': !isMenuTersedia(item.status) }"
          :style="{ animationDelay: `${index * 55}ms` }"
          @click="openDetail(item)"
        >
          <!-- Status Badge -->
          <div class="status-badge" :class="isMenuTersedia(item.status) ? 'badge-available' : 'badge-sold'">
            <ion-icon :icon="isMenuTersedia(item.status) ? checkmarkCircle : closeCircle" size="small"></ion-icon>
            {{ isMenuTersedia(item.status) ? 'Tersedia' : 'Habis' }}
          </div>

          <!-- Stok Badge -->
          <div class="stok-badge">
            <ion-icon :icon="layersOutline" size="small"></ion-icon>
            {{ getStokTampil(item) }}
          </div>

          <!-- Menu Image -->
          <div class="menu-img-wrap">
            <img
              v-if="item.foto"
              :src="getFotoUrl(item.foto)"
              :alt="item.nama_menu"
              class="menu-img"
              @error="onImgError"
            />
            <div v-else class="menu-img-placeholder">
              <ion-icon :icon="restaurantOutline" class="placeholder-icon"></ion-icon>
            </div>
            <div v-if="!isMenuTersedia(item.status)" class="img-overlay">
              <span>HABIS</span>
            </div>
            <!-- View Detail Hint -->
            <div class="view-hint">
              <ion-icon :icon="eyeOutline"></ion-icon>
              Lihat Detail
            </div>
          </div>

          <!-- Card Body -->
          <div class="card-body">
            <div class="kategori-tag">{{ item.nama_kategori || 'Umum' }}</div>
            <h3 class="menu-name">{{ item.nama_menu }}</h3>
            <p v-if="item.deskripsi" class="menu-desc">{{ item.deskripsi }}</p>
            <div class="card-footer">
              <span class="menu-price">{{ formatHarga(item.harga) }}</span>
              <span class="stok-info">
                <ion-icon :icon="layersOutline" size="small"></ion-icon>
                {{ getStokTampil(item) }} porsi
              </span>
            </div>
          </div>
        </div>
      </div>

      <!-- LIST VIEW -->
      <div v-else class="menu-list">
        <div
          v-for="(item, index) in filteredMenus"
          :key="item.id_menu"
          class="list-item"
          :class="{ 'unavailable': !isMenuTersedia(item.status) }"
          :style="{ animationDelay: `${index * 40}ms` }"
          @click="openDetail(item)"
        >
          <div class="list-img-wrap">
            <img
              v-if="item.foto"
              :src="getFotoUrl(item.foto)"
              :alt="item.nama_menu"
              class="list-img"
              @error="onImgError"
            />
            <div v-else class="list-img-placeholder">
              <ion-icon :icon="restaurantOutline"></ion-icon>
            </div>
            <div v-if="!isMenuTersedia(item.status)" class="list-img-overlay">HABIS</div>
          </div>
          <div class="list-info">
            <div class="list-top">
              <span class="kategori-tag small">{{ item.nama_kategori || 'Umum' }}</span>
              <span class="status-pill" :class="isMenuTersedia(item.status) ? 'pill-available' : 'pill-sold'">
                {{ isMenuTersedia(item.status) ? 'Tersedia' : 'Habis' }}
              </span>
            </div>
            <h3 class="list-name">{{ item.nama_menu }}</h3>
            <p v-if="item.deskripsi" class="list-desc">{{ item.deskripsi }}</p>
            <div class="list-bottom">
              <span class="menu-price">{{ formatHarga(item.harga) }}</span>
              <span class="stok-info">
                <ion-icon :icon="layersOutline" size="small"></ion-icon>
                {{ getStokTampil(item) }} porsi
              </span>
            </div>
          </div>
          <ion-icon :icon="chevronForwardOutline" class="list-arrow"></ion-icon>
        </div>
      </div>

      <!-- DETAIL MODAL -->
      <ion-modal :is-open="showDetail" @did-dismiss="showDetail = false" class="detail-modal">
        <ion-header>
          <ion-toolbar class="modal-toolbar">
            <ion-title>Detail Menu</ion-title>
            <ion-buttons slot="end">
              <ion-button @click="showDetail = false">
                <ion-icon :icon="closeOutline"></ion-icon>
              </ion-button>
            </ion-buttons>
          </ion-toolbar>
        </ion-header>

        <ion-content class="modal-content" v-if="detailMenu">
          <!-- Hero Image -->
          <div class="detail-hero">
            <img
              v-if="detailMenu.foto"
              :src="getFotoUrl(detailMenu.foto)"
              :alt="detailMenu.nama_menu"
              class="detail-hero-img"
              @error="onDetailImgError"
            />
            <div v-else class="detail-hero-placeholder">
              <ion-icon :icon="restaurantOutline"></ion-icon>
            </div>
            <div class="detail-hero-overlay">
              <div class="detail-status-badge" :class="isMenuTersedia(detailMenu.status) ? 'badge-available' : 'badge-sold'">
                <ion-icon :icon="isMenuTersedia(detailMenu.status) ? checkmarkCircle : closeCircle"></ion-icon>
                {{ isMenuTersedia(detailMenu.status) ? 'Tersedia' : 'Habis' }}
              </div>
            </div>
          </div>

          <!-- Detail Info -->
          <div class="detail-body">
            <!-- Category & Name -->
            <div class="detail-header-section">
              <div class="detail-kategori">{{ detailMenu.nama_kategori || 'Umum' }}</div>
              <h1 class="detail-name">{{ detailMenu.nama_menu }}</h1>
              <div class="detail-price-row">
                <span class="detail-price">{{ formatHarga(detailMenu.harga) }}</span>
                <span class="detail-id">#{{ detailMenu.id_menu }}</span>
              </div>
            </div>

            <div class="detail-divider"></div>

            <!-- Deskripsi -->
            <div v-if="detailMenu.deskripsi" class="detail-section">
              <h4 class="section-label">
                <ion-icon :icon="documentTextOutline"></ion-icon>
                Deskripsi
              </h4>
              <p class="detail-desc-text">{{ detailMenu.deskripsi }}</p>
            </div>

            <!-- Info Grid -->
            <div class="info-grid">
              <div class="info-card">
                <div class="info-icon-wrap orange">
                  <ion-icon :icon="layersOutline"></ion-icon>
                </div>
                <div class="info-content">
                  <span class="info-label">Stok Saat Ini</span>
                  <span class="info-value">{{ detailMenu.stok ?? '-' }} porsi</span>
                </div>
              </div>

              <div class="info-card">
                <div class="info-icon-wrap green">
                  <ion-icon :icon="refreshCircleOutline"></ion-icon>
                </div>
                <div class="info-content">
                  <span class="info-label">Update Terakhir</span>
                  <span class="info-value">{{ detailMenu.last_porsi ?? '-' }} porsi</span>
                </div>
              </div>

              <div class="info-card">
                <div class="info-icon-wrap blue">
                  <ion-icon :icon="calendarOutline"></ion-icon>
                </div>
                <div class="info-content">
                  <span class="info-label">Tanggal Update</span>
                  <span class="info-value">{{ formatDate(detailMenu.last_update) }}</span>
                </div>
              </div>

              <div class="info-card">
                <div class="info-icon-wrap red">
                  <ion-icon :icon="pricetagOutline"></ion-icon>
                </div>
                <div class="info-content">
                  <span class="info-label">Status</span>
                  <span class="info-value" :class="isMenuTersedia(detailMenu.status) ? 'text-green' : 'text-red'">
                    {{ isMenuTersedia(detailMenu.status) ? 'Tersedia' : 'Tidak Tersedia' }}
                  </span>
                </div>
              </div>
            </div>

            <!-- Foto URL info -->
            <div v-if="detailMenu.foto" class="detail-section">
              <h4 class="section-label">
                <ion-icon :icon="imageOutline"></ion-icon>
                Foto
              </h4>
              <div class="foto-info">
                <ion-icon :icon="imageOutline" class="foto-icon"></ion-icon>
                <span class="foto-name">{{ detailMenu.foto }}</span>
              </div>
            </div>

            <!-- Riwayat placeholder note -->
            <div class="detail-note">
              <ion-icon :icon="informationCircleOutline"></ion-icon>
              <span>Data stok diperbarui setiap hari melalui update stok harian</span>
            </div>
          </div>
        </ion-content>
      </ion-modal>

    </ion-content>
  </ion-page>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue';
import { useRouter } from 'vue-router';
import axios from 'axios';
import {
  IonPage, IonHeader, IonToolbar, IonTitle, IonContent,
  IonButtons, IonButton, IonBackButton, IonIcon, IonChip,
  IonSearchbar, IonModal, toastController
} from '@ionic/vue';
import {
  restaurantOutline, searchOutline, layersOutline, closeOutline,
  checkmarkCircle, closeCircle, gridOutline, listOutline, eyeOutline,
  chevronForwardOutline, refreshOutline, documentTextOutline,
  calendarOutline, pricetagOutline, imageOutline, refreshCircleOutline,
  informationCircleOutline
} from 'ionicons/icons';

const router = useRouter();

const menus = ref([]);
const kategoriList = ref([]);
const isLoading = ref(true);
const searchQuery = ref('');
const selectedKategori = ref(null);
const viewMode = ref('grid');
const statusFilter = ref('all');
const showDetail = ref(false);
const detailMenu = ref(null);

// ── Helpers ──────────────────────────────────────────────────────
const isMenuTersedia = (status) => {
  if (!status) return false;
  const s = status.toString().toLowerCase().trim();
  return s === 'ada' || s === 'tersedia' || s === 'available';
};

const getFotoUrl = (foto) => {
  if (!foto) return '';
  if (foto.startsWith('http://') || foto.startsWith('https://')) return foto;
  return `http://localhost/api-resto/uploads/${foto}`;
};

const formatHarga = (val) => {
  if (!val) return '-';
  if (typeof val === 'string' && val.toLowerCase().includes('rp')) return val.trim();
  const angka = parseInt(val.toString().replace(/\D/g, ''), 10);
  if (isNaN(angka)) return val;
  return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 }).format(angka);
};

const getStokTampil = (item) => {
  if (item.last_porsi !== undefined && item.last_porsi !== null) return item.last_porsi;
  return item.stok ?? '-';
};

const formatDate = (dateStr) => {
  if (!dateStr) return '-';
  try {
    return new Date(dateStr).toLocaleDateString('id-ID', { day: '2-digit', month: 'short', year: 'numeric' });
  } catch {
    return dateStr;
  }
};

// ── Computed ─────────────────────────────────────────────────────
const filteredMenus = computed(() => {
  return menus.value.filter(m => {
    const q = searchQuery.value.toLowerCase();
    const matchSearch =
      m.nama_menu?.toLowerCase().includes(q) ||
      m.deskripsi?.toLowerCase().includes(q) ||
      m.nama_kategori?.toLowerCase().includes(q);
    const matchKat =
      selectedKategori.value === null ||
      parseInt(m.id_kategori) === parseInt(selectedKategori.value);
    const matchStatus =
      statusFilter.value === 'all' ||
      (statusFilter.value === 'available' && isMenuTersedia(m.status)) ||
      (statusFilter.value === 'habis' && !isMenuTersedia(m.status));
    return matchSearch && matchKat && matchStatus;
  });
});

const menusAvailable = computed(() =>
  menus.value.filter(m => isMenuTersedia(m.status)).length
);

// ── Actions ───────────────────────────────────────────────────────
const selectKategori = (id) => { selectedKategori.value = id; };

const resetFilter = () => {
  searchQuery.value = '';
  selectedKategori.value = null;
  statusFilter.value = 'all';
};

const openDetail = (item) => {
  detailMenu.value = item;
  showDetail.value = true;
};

const onImgError = (e) => {
  e.target.style.display = 'none';
};

const onDetailImgError = (e) => {
  e.target.style.display = 'none';
};

const showToast = async (message, color = 'dark') => {
  const toast = await toastController.create({ message, duration: 2000, color, position: 'top' });
  await toast.present();
};

const loadMenus = async () => {
  isLoading.value = true;
  try {
    const res = await axios.get('http://localhost/api-resto/menu.php');
    if (res.data.status === 'success') {
      menus.value = res.data.data;
      const katMap = {};
      res.data.data.forEach(m => {
        if (m.id_kategori && m.nama_kategori && !katMap[m.id_kategori]) {
          katMap[m.id_kategori] = {
            id_kategori: parseInt(m.id_kategori),
            nama_kategori: m.nama_kategori
          };
        }
      });
      kategoriList.value = Object.values(katMap);
    }
  } catch (err) {
    console.error('Gagal memuat menu:', err);
    showToast('Gagal memuat data menu', 'danger');
  } finally {
    isLoading.value = false;
  }
};

onMounted(() => {
  const user = JSON.parse(localStorage.getItem('user') || '{}');
  if (!user.id_user && !user.id) {
    router.replace('/login');
    return;
  }
  loadMenus();
});
</script>

<style scoped>
/* ================================================================
   WESTERN FAST FOOD THEME — Kasir Menu View Page
   ================================================================ */

/* ── TOOLBAR ── */
.kasir-toolbar {
  --background: #B94A00;
  --color: #ffffff;
}

.filter-toolbar {
  --background: #ffffff;
  --border-color: #f0d5c0;
  --min-height: 56px;
}

.tabs-toolbar {
  --background: #FFF0E6;
  --min-height: 52px;
  padding: 0 4px 8px;
  border-bottom: 3px solid #E8520A;
}

.toolbar-title {
  display: flex;
  align-items: center;
  gap: 8px;
  font-family: 'Georgia', 'Times New Roman', serif;
  font-weight: 700;
  letter-spacing: 0.5px;
  font-size: 17px;
}

.title-icon {
  font-size: 22px;
  color: #FFD580;
}

.refresh-btn {
  color: #FFD580;
}

/* ── SEARCHBAR ── */
.custom-searchbar {
  --background: #FFF3EC;
  --color: #3D1C00;
  --placeholder-color: #C4845A;
  --icon-color: #E8520A;
  --clear-button-color: #E8520A;
  --border-radius: 12px;
  padding: 4px 8px;
}

/* ── CATEGORY CHIPS ── */
.category-scroll {
  display: flex;
  gap: 8px;
  overflow-x: auto;
  padding: 4px 8px;
  scrollbar-width: none;
}
.category-scroll::-webkit-scrollbar { display: none; }

.category-chip {
  flex-shrink: 0;
  font-size: 12px;
  font-weight: 700;
  font-family: 'Georgia', serif;
  text-transform: uppercase;
  letter-spacing: 0.5px;
  transition: all 0.2s ease;
  cursor: pointer;
  --background: #ffffff;
  --color: #7A3B10;
  border: 1.5px solid #e8c0a0;
}

.category-chip.active {
  --background: #E8520A;
  --color: #ffffff;
  border-color: #B94A00;
  transform: scale(1.05);
  box-shadow: 0 3px 10px rgba(232,82,10,0.35);
}

/* ── CONTENT ── */
.kasir-content {
  --background: #FFF8F2;
}

/* ── STATS BAR ── */
.stats-bar {
  display: flex;
  align-items: center;
  justify-content: center;
  background: linear-gradient(135deg, #B94A00 0%, #E8520A 60%, #FF6B1A 100%);
  padding: 14px 20px;
}

.stat-item {
  flex: 1;
  text-align: center;
  display: flex;
  flex-direction: column;
  gap: 2px;
}

.stat-number {
  font-size: 24px;
  font-weight: 800;
  color: #FFD580;
  font-family: 'Georgia', serif;
  line-height: 1;
  text-shadow: 0 1px 4px rgba(0,0,0,0.3);
}

.stat-label {
  font-size: 10px;
  color: rgba(255,255,255,0.8);
  text-transform: uppercase;
  letter-spacing: 1px;
  font-weight: 600;
}

.stat-divider {
  width: 1px;
  height: 32px;
  background: rgba(255,255,255,0.3);
  margin: 0 12px;
}

/* ── VIEW TOGGLE BAR ── */
.view-toggle-bar {
  display: flex;
  align-items: center;
  justify-content: space-between;
  padding: 10px 16px;
  background: #ffffff;
  border-bottom: 1.5px solid #f0d5c0;
  gap: 12px;
}

.view-toggle {
  display: flex;
  background: #FFF0E6;
  border-radius: 10px;
  padding: 3px;
  gap: 2px;
  border: 1.5px solid #e8c0a0;
}

.toggle-btn {
  display: flex;
  align-items: center;
  gap: 5px;
  padding: 6px 12px;
  border: none;
  background: transparent;
  border-radius: 7px;
  font-size: 12px;
  font-weight: 700;
  color: #7A3B10;
  cursor: pointer;
  transition: all 0.2s;
  font-family: 'Georgia', serif;
}

.toggle-btn.active {
  background: #E8520A;
  color: #ffffff;
  box-shadow: 0 2px 8px rgba(232,82,10,0.3);
}

.filter-tags {
  display: flex;
  gap: 6px;
  overflow-x: auto;
  scrollbar-width: none;
}
.filter-tags::-webkit-scrollbar { display: none; }

.filter-tag {
  flex-shrink: 0;
  padding: 5px 12px;
  border: 1.5px solid #e8c0a0;
  border-radius: 20px;
  background: #FFF0E6;
  font-size: 11px;
  font-weight: 700;
  color: #7A3B10;
  cursor: pointer;
  transition: all 0.2s;
  font-family: 'Georgia', serif;
  text-transform: uppercase;
  letter-spacing: 0.5px;
}

.filter-tag.active {
  background: #3D1C00;
  color: #FFD580;
  border-color: #3D1C00;
}

/* ── SKELETON ── */
.menu-grid,
.menu-list {
  padding: 16px;
}

.menu-grid {
  display: grid;
  grid-template-columns: repeat(2, 1fr);
  gap: 12px;
}

@media (min-width: 600px) {
  .menu-grid { grid-template-columns: repeat(3, 1fr); }
}

.skeleton-card {
  background: #ffffff;
  border-radius: 14px;
  overflow: hidden;
  animation: pulse 1.4s ease-in-out infinite;
  border: 1.5px solid #f0d5c0;
}

.skeleton-img { height: 130px; background: #fce5d4; }
.skeleton-body { padding: 12px; display: flex; flex-direction: column; gap: 8px; }
.skeleton-line { height: 10px; border-radius: 5px; background: #fce5d4; }
.skeleton-line.long { width: 80%; }
.skeleton-line.medium { width: 60%; }
.skeleton-line.short { width: 40%; }

@keyframes pulse {
  0%, 100% { opacity: 1; }
  50% { opacity: 0.55; }
}

/* ── EMPTY STATE ── */
.empty-state {
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  padding: 60px 20px;
  text-align: center;
  color: #C4845A;
}

.empty-icon {
  font-size: 56px;
  margin-bottom: 16px;
  opacity: 0.45;
  color: #E8520A;
}

.empty-state h3 {
  color: #3D1C00;
  margin: 0 0 8px;
  font-family: 'Georgia', serif;
}

.reset-btn {
  --background: #E8520A;
  --color: #fff;
  margin-top: 16px;
  font-weight: 700;
}

/* ── GRID MENU CARD ── */
.menu-card {
  background: #ffffff;
  border-radius: 16px;
  overflow: hidden;
  position: relative;
  border: 1.5px solid #f0d0b0;
  transition: transform 0.2s ease, box-shadow 0.2s ease;
  animation: cardSlideIn 0.4s ease both;
  box-shadow: 0 2px 8px rgba(185,74,0,0.08);
  cursor: pointer;
}

@keyframes cardSlideIn {
  from { opacity: 0; transform: translateY(16px); }
  to { opacity: 1; transform: translateY(0); }
}

.menu-card:hover {
  transform: translateY(-4px);
  box-shadow: 0 12px 28px rgba(185,74,0,0.18);
}

.menu-card:hover .view-hint { opacity: 1; }
.menu-card:hover .menu-img { transform: scale(1.06); }

.menu-card.unavailable { opacity: 0.6; }

.status-badge {
  position: absolute;
  top: 8px;
  left: 8px;
  z-index: 3;
  display: flex;
  align-items: center;
  gap: 4px;
  font-size: 9px;
  font-weight: 800;
  padding: 3px 8px;
  border-radius: 20px;
  text-transform: uppercase;
  letter-spacing: 0.6px;
}

.badge-available {
  background: #1E8A4C;
  color: #fff;
  box-shadow: 0 2px 6px rgba(30,138,76,0.4);
}
.badge-sold {
  background: #C0392B;
  color: #fff;
  box-shadow: 0 2px 6px rgba(192,57,43,0.4);
}

.stok-badge {
  position: absolute;
  top: 8px;
  right: 8px;
  z-index: 3;
  display: flex;
  align-items: center;
  gap: 3px;
  font-size: 9px;
  font-weight: 800;
  padding: 3px 7px;
  border-radius: 20px;
  background: rgba(61,28,0,0.75);
  color: #FFD580;
  backdrop-filter: blur(4px);
}

.menu-img-wrap {
  position: relative;
  height: 130px;
  background: #fce5d4;
  overflow: hidden;
}

.menu-img {
  width: 100%;
  height: 100%;
  object-fit: cover;
  transition: transform 0.3s ease;
}

.menu-img-placeholder {
  width: 100%;
  height: 100%;
  display: flex;
  align-items: center;
  justify-content: center;
  background: linear-gradient(135deg, #fce5d4 0%, #fff0e6 100%);
}

.placeholder-icon {
  font-size: 42px;
  color: rgba(185,74,0,0.2);
}

.img-overlay {
  position: absolute;
  inset: 0;
  background: rgba(61,28,0,0.65);
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 18px;
  font-weight: 900;
  color: #FF6B6B;
  letter-spacing: 4px;
  font-family: 'Georgia', serif;
  z-index: 2;
}

.view-hint {
  position: absolute;
  inset: 0;
  background: rgba(232,82,10,0.75);
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 6px;
  font-size: 13px;
  font-weight: 800;
  color: #ffffff;
  letter-spacing: 1px;
  font-family: 'Georgia', serif;
  opacity: 0;
  transition: opacity 0.2s ease;
  z-index: 4;
}

.card-body {
  padding: 10px 12px 12px;
  background: #ffffff;
}

.card-body::before {
  content: '';
  display: block;
  height: 3px;
  background: linear-gradient(90deg, #E8520A, #FF6B1A);
  margin: -10px -12px 8px;
}

.kategori-tag {
  font-size: 9px;
  font-weight: 800;
  color: #B94A00;
  text-transform: uppercase;
  letter-spacing: 1px;
  margin-bottom: 4px;
}

.kategori-tag.small {
  font-size: 8px;
}

.menu-name {
  font-size: 14px;
  font-weight: 700;
  color: #3D1C00;
  margin: 0 0 4px;
  line-height: 1.3;
  display: -webkit-box;
  -webkit-line-clamp: 2;
  -webkit-box-orient: vertical;
  overflow: hidden;
  font-family: 'Georgia', serif;
}

.menu-desc {
  font-size: 11px;
  color: #C4845A;
  margin: 0 0 8px;
  display: -webkit-box;
  -webkit-line-clamp: 2;
  -webkit-box-orient: vertical;
  overflow: hidden;
}

.card-footer {
  display: flex;
  align-items: center;
  justify-content: space-between;
}

.menu-price {
  font-size: 14px;
  font-weight: 800;
  color: #B94A00;
  font-family: 'Georgia', serif;
}

.stok-info {
  display: flex;
  align-items: center;
  gap: 3px;
  font-size: 10px;
  color: #7A3B10;
  background: #FFF0E6;
  padding: 2px 7px;
  border-radius: 10px;
}

/* ── LIST VIEW ── */
.menu-list {
  display: flex;
  flex-direction: column;
  gap: 10px;
}

.list-item {
  display: flex;
  align-items: center;
  gap: 12px;
  background: #ffffff;
  border-radius: 14px;
  padding: 12px;
  border: 1.5px solid #f0d0b0;
  cursor: pointer;
  transition: all 0.2s ease;
  animation: cardSlideIn 0.4s ease both;
  border-left: 4px solid #E8520A;
}

.list-item:hover {
  transform: translateX(4px);
  box-shadow: 0 4px 16px rgba(185,74,0,0.12);
}

.list-item.unavailable { opacity: 0.6; }

.list-img-wrap {
  position: relative;
  width: 80px;
  height: 80px;
  flex-shrink: 0;
  border-radius: 10px;
  overflow: hidden;
  background: #fce5d4;
}

.list-img {
  width: 100%;
  height: 100%;
  object-fit: cover;
}

.list-img-placeholder {
  width: 100%;
  height: 100%;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 28px;
  color: rgba(185,74,0,0.25);
}

.list-img-overlay {
  position: absolute;
  inset: 0;
  background: rgba(61,28,0,0.65);
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 10px;
  font-weight: 900;
  color: #FF6B6B;
  letter-spacing: 2px;
}

.list-info {
  flex: 1;
  min-width: 0;
}

.list-top {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 6px;
  margin-bottom: 4px;
}

.status-pill {
  font-size: 9px;
  font-weight: 800;
  padding: 2px 8px;
  border-radius: 10px;
  text-transform: uppercase;
  letter-spacing: 0.5px;
  flex-shrink: 0;
}

.pill-available { background: rgba(30,138,76,0.12); color: #1E8A4C; }
.pill-sold { background: rgba(192,57,43,0.1); color: #C0392B; }

.list-name {
  font-size: 15px;
  font-weight: 700;
  color: #3D1C00;
  margin: 0 0 3px;
  font-family: 'Georgia', serif;
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
}

.list-desc {
  font-size: 11px;
  color: #C4845A;
  margin: 0 0 6px;
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
}

.list-bottom {
  display: flex;
  align-items: center;
  gap: 10px;
}

.list-arrow {
  font-size: 20px;
  color: #C4845A;
  flex-shrink: 0;
}

/* ── DETAIL MODAL ── */
.detail-modal {
  --height: 88%;
  --border-radius: 20px 20px 0 0;
}

.modal-toolbar {
  --background: #B94A00;
  --color: #ffffff;
}

.modal-content {
  --background: #FFF8F2;
}

.detail-hero {
  position: relative;
  width: 100%;
  height: 240px;
  background: #fce5d4;
  overflow: hidden;
}

.detail-hero-img {
  width: 100%;
  height: 100%;
  object-fit: cover;
}

.detail-hero-placeholder {
  width: 100%;
  height: 100%;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 72px;
  color: rgba(185,74,0,0.2);
  background: linear-gradient(135deg, #fce5d4 0%, #fff0e6 100%);
}

.detail-hero-overlay {
  position: absolute;
  bottom: 12px;
  left: 12px;
}

.detail-status-badge {
  display: inline-flex;
  align-items: center;
  gap: 5px;
  font-size: 11px;
  font-weight: 800;
  padding: 5px 14px;
  border-radius: 20px;
  text-transform: uppercase;
  letter-spacing: 0.8px;
  backdrop-filter: blur(8px);
}

.detail-body {
  padding: 20px;
}

.detail-header-section {
  margin-bottom: 16px;
}

.detail-kategori {
  font-size: 11px;
  font-weight: 800;
  color: #E8520A;
  text-transform: uppercase;
  letter-spacing: 1.5px;
  margin-bottom: 8px;
}

.detail-name {
  font-size: 24px;
  font-weight: 800;
  color: #3D1C00;
  margin: 0 0 10px;
  font-family: 'Georgia', serif;
  line-height: 1.2;
}

.detail-price-row {
  display: flex;
  align-items: center;
  justify-content: space-between;
}

.detail-price {
  font-size: 22px;
  font-weight: 800;
  color: #B94A00;
  font-family: 'Georgia', serif;
}

.detail-id {
  font-size: 12px;
  color: #C4845A;
  background: #FFF0E6;
  padding: 3px 10px;
  border-radius: 8px;
  font-family: monospace;
}

.detail-divider {
  height: 2px;
  background: linear-gradient(90deg, #E8520A, transparent);
  margin: 16px 0;
  border-radius: 2px;
}

.detail-section {
  margin-bottom: 16px;
}

.section-label {
  display: flex;
  align-items: center;
  gap: 6px;
  font-size: 12px;
  font-weight: 800;
  color: #7A3B10;
  text-transform: uppercase;
  letter-spacing: 1px;
  margin: 0 0 8px;
  font-family: 'Georgia', serif;
}

.detail-desc-text {
  font-size: 14px;
  color: #5A2A00;
  line-height: 1.6;
  background: #ffffff;
  padding: 12px 16px;
  border-radius: 10px;
  border: 1.5px solid #f0d5c0;
  border-left: 4px solid #E8520A;
  margin: 0;
}

/* ── INFO GRID ── */
.info-grid {
  display: grid;
  grid-template-columns: repeat(2, 1fr);
  gap: 10px;
  margin-bottom: 16px;
}

.info-card {
  display: flex;
  align-items: center;
  gap: 10px;
  background: #ffffff;
  border-radius: 12px;
  padding: 12px;
  border: 1.5px solid #f0d5c0;
}

.info-icon-wrap {
  width: 36px;
  height: 36px;
  border-radius: 10px;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 18px;
  flex-shrink: 0;
}

.info-icon-wrap.orange { background: rgba(232,82,10,0.12); color: #E8520A; }
.info-icon-wrap.green  { background: rgba(30,138,76,0.12); color: #1E8A4C; }
.info-icon-wrap.blue   { background: rgba(33,97,190,0.12); color: #2161BE; }
.info-icon-wrap.red    { background: rgba(192,57,43,0.1); color: #C0392B; }

.info-content {
  display: flex;
  flex-direction: column;
  gap: 2px;
  min-width: 0;
}

.info-label {
  font-size: 10px;
  color: #C4845A;
  text-transform: uppercase;
  letter-spacing: 0.5px;
  font-weight: 600;
}

.info-value {
  font-size: 13px;
  font-weight: 800;
  color: #3D1C00;
  font-family: 'Georgia', serif;
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
}

.text-green { color: #1E8A4C !important; }
.text-red   { color: #C0392B !important; }

/* ── FOTO INFO ── */
.foto-info {
  display: flex;
  align-items: center;
  gap: 8px;
  background: #ffffff;
  padding: 10px 14px;
  border-radius: 10px;
  border: 1.5px solid #f0d5c0;
}

.foto-icon {
  font-size: 18px;
  color: #E8520A;
  flex-shrink: 0;
}

.foto-name {
  font-size: 12px;
  color: #7A3B10;
  font-family: monospace;
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
}

/* ── NOTE ── */
.detail-note {
  display: flex;
  align-items: flex-start;
  gap: 8px;
  background: rgba(232,82,10,0.06);
  border: 1.5px solid rgba(232,82,10,0.2);
  border-radius: 10px;
  padding: 12px 14px;
  font-size: 12px;
  color: #7A3B10;
  line-height: 1.5;
  margin-top: 8px;
}

.detail-note ion-icon {
  font-size: 16px;
  color: #E8520A;
  flex-shrink: 0;
  margin-top: 1px;
}
</style>