<template>
  <ion-page>
    <ion-header>
      <ion-toolbar class="trx-toolbar">
        <ion-buttons slot="start">
          <ion-back-button default-href="/dashboard"></ion-back-button>
        </ion-buttons>
        <ion-title>
          <span class="toolbar-title">
            <ion-icon :icon="receiptOutline" class="title-icon"></ion-icon>
            Transaksi
          </span>
        </ion-title>
        <ion-buttons slot="end">
          <ion-button @click="loadTransaksi" class="refresh-btn">
            <ion-icon :icon="refreshOutline"></ion-icon>
          </ion-button>
        </ion-buttons>
      </ion-toolbar>

      <!-- Tab Navigation -->
      <ion-toolbar class="tab-toolbar">
        <div class="page-tabs">
          <button
            :class="['page-tab', activeTab === 'buat' ? 'active' : '']"
            @click="activeTab = 'buat'"
          >
            <ion-icon :icon="addCircleOutline"></ion-icon>
            Buat Transaksi
          </button>
          <button
            :class="['page-tab', activeTab === 'riwayat' ? 'active' : '']"
            @click="activeTab = 'riwayat'"
          >
            <ion-icon :icon="listOutline"></ion-icon>
            Riwayat
          </button>
        </div>
      </ion-toolbar>
    </ion-header>

    <ion-content class="trx-content">

      <!-- ══════════ TAB: BUAT TRANSAKSI ══════════ -->
      <div v-if="activeTab === 'buat'">

        <!-- Step Indicator -->
        <div class="step-bar">
          <div v-for="(step, i) in steps" :key="i" :class="['step-item', currentStep >= i ? 'done' : '']">
            <div class="step-circle">
              <ion-icon v-if="currentStep > i" :icon="checkmarkOutline"></ion-icon>
              <span v-else>{{ i + 1 }}</span>
            </div>
            <span class="step-label">{{ step }}</span>
            <div v-if="i < steps.length - 1" :class="['step-line', currentStep > i ? 'done' : '']"></div>
          </div>
        </div>

        <!-- ─── STEP 0: Pilih Menu ─── -->
        <div v-if="currentStep === 0" class="step-section">
          <div class="section-header">
            <h2 class="section-title">Pilih Menu</h2>
            <p class="section-sub">Tambahkan item ke keranjang</p>
          </div>

          <!-- Searchbar -->
          <ion-searchbar
            v-model="menuSearch"
            placeholder="Cari menu..."
            :debounce="250"
            class="custom-searchbar"
          ></ion-searchbar>

          <!-- Category Filter -->
          <div class="cat-scroll">
            <ion-chip
              :class="['cat-chip', selectedKat === null ? 'active' : '']"
              @click="selectedKat = null"
            >Semua</ion-chip>
            <ion-chip
              v-for="kat in kategoriList"
              :key="kat.id_kategori"
              :class="['cat-chip', selectedKat === kat.id_kategori ? 'active' : '']"
              @click="selectedKat = kat.id_kategori"
            >{{ kat.nama_kategori }}</ion-chip>
          </div>

          <!-- Menu List -->
          <div v-if="loadingMenu" class="menu-list-items">
            <div v-for="n in 5" :key="n" class="menu-sk">
              <div class="sk-img"></div>
              <div class="sk-body">
                <div class="sk-line w70"></div>
                <div class="sk-line w40"></div>
              </div>
              <div class="sk-btn"></div>
            </div>
          </div>

          <div v-else class="menu-list-items">
            <div
              v-for="item in filteredMenuItems"
              :key="item.id_menu"
              class="menu-row"
              :class="{ 'row-unavail': !isAvailable(item) }"
            >
              <div class="row-img-wrap">
                <img v-if="item.foto" :src="getImgUrl(item.foto)" :alt="item.nama_menu" class="row-img" @error="onImgErr" />
                <div v-else class="row-img-ph"><ion-icon :icon="restaurantOutline"></ion-icon></div>
                <div v-if="!isAvailable(item)" class="row-img-overlay">HABIS</div>
              </div>
              <div class="row-info">
                <div class="row-kat">{{ item.nama_kategori }}</div>
                <div class="row-name">{{ item.nama_menu }}</div>
                <div class="row-price">{{ formatHarga(item.harga) }}</div>
              </div>
              <div class="row-actions">
                <div v-if="getCartQty(item.id_menu) > 0" class="qty-control">
                  <button class="qty-btn minus" @click="removeFromCart(item)">-</button>
                  <span class="qty-val">{{ getCartQty(item.id_menu) }}</span>
                  <button class="qty-btn plus" @click="addToCart(item)" :disabled="!isAvailable(item)">+</button>
                </div>
                <button
                  v-else
                  class="add-btn"
                  @click="addToCart(item)"
                  :disabled="!isAvailable(item)"
                >
                  <ion-icon :icon="addOutline"></ion-icon>
                </button>
              </div>
            </div>
          </div>
        </div>

        <!-- ─── STEP 1: Keranjang & Meja ─── -->
        <div v-if="currentStep === 1" class="step-section">
          <!-- Customer Name -->
          <div class="section-header">
            <h2 class="section-title">Detail Pesanan</h2>
          </div>

          <div class="form-card">
            <div class="form-group">
              <label class="form-label">
                <ion-icon :icon="personOutline"></ion-icon>
                Nama Pelanggan
              </label>
              <input
                v-model="namaKostumer"
                class="form-input"
                placeholder="Masukkan nama pelanggan..."
              />
            </div>

            <div class="form-group">
              <label class="form-label">
                <ion-icon :icon="cardOutline"></ion-icon>
                Metode Pembayaran
              </label>
              <div class="pay-options">
                <button
                  v-for="pay in ['Cash', 'Debit', 'QRIS']"
                  :key="pay"
                  :class="['pay-btn', metodeByr === pay ? 'active' : '']"
                  @click="metodeByr = pay"
                >{{ pay }}</button>
              </div>
            </div>

            <!-- Meja Selector -->
            <div class="form-group">
              <label class="form-label">
                <ion-icon :icon="gridOutline"></ion-icon>
                Pilih Meja
              </label>
              <div v-if="loadingMeja" class="meja-mini-grid">
                <div v-for="n in 8" :key="n" class="meja-mini-sk"></div>
              </div>
              <div v-else class="meja-mini-grid">
                <button
                  v-for="meja in mejaList"
                  :key="meja.id_meja"
                  :class="['meja-mini', getMejaClass(meja)]"
                  @click="pickMeja(meja)"
                >
                  <span class="meja-num">{{ meja['no.meja'] || meja.no_meja }}</span>
                  <span class="meja-kap">
                    <ion-icon :icon="peopleOutline" size="small"></ion-icon>
                    {{ meja.kapasitas }}
                  </span>
                  <span class="meja-st">{{ getMejaLabel(meja.status) }}</span>
                </button>
              </div>
            </div>
          </div>

          <!-- Cart Summary -->
          <div class="cart-section">
            <h3 class="cart-title">
              <ion-icon :icon="cartOutline"></ion-icon>
              Keranjang ({{ cartItems.length }} item)
            </h3>

            <div v-if="cartItems.length === 0" class="cart-empty">
              <ion-icon :icon="cartOutline"></ion-icon>
              <p>Keranjang kosong. Kembali ke langkah sebelumnya.</p>
            </div>

            <div v-else class="cart-list">
              <div v-for="ci in cartItems" :key="ci.id_menu" class="cart-row">
                <div class="cart-row-info">
                  <div class="cart-name">{{ ci.nama_menu }}</div>
                  <div class="cart-price-unit">{{ formatHarga(ci.harga) }} × {{ ci.qty }}</div>
                  <div class="cart-note-wrap">
                    <input
                      class="cart-note"
                      v-model="ci.catatan"
                      placeholder="Catatan (opsional)..."
                    />
                  </div>
                </div>
                <div class="cart-row-right">
                  <div class="cart-sub">{{ formatCartTotal(ci) }}</div>
                  <div class="qty-control small">
                    <button class="qty-btn minus" @click="decreaseCartItem(ci)">-</button>
                    <span class="qty-val">{{ ci.qty }}</span>
                    <button class="qty-btn plus" @click="increaseCartItem(ci)">+</button>
                  </div>
                </div>
              </div>
            </div>

            <!-- Total -->
            <div class="total-bar">
              <span class="total-label">Total</span>
              <span class="total-val">{{ formatHarga(grandTotal.toString()) }}</span>
            </div>
          </div>
        </div>

        <!-- ─── STEP 2: Konfirmasi ─── -->
        <div v-if="currentStep === 2" class="step-section">
          <div class="section-header">
            <h2 class="section-title">Konfirmasi Pesanan</h2>
          </div>

          <div class="confirm-card">
            <div class="confirm-row">
              <span class="cr-label">Pelanggan</span>
              <span class="cr-val">{{ namaKostumer || '-' }}</span>
            </div>
            <div class="confirm-row">
              <span class="cr-label">Meja</span>
              <span class="cr-val">{{ selectedMeja ? `Meja ${selectedMeja['no.meja'] || selectedMeja.no_meja}` : '-' }}</span>
            </div>
            <div class="confirm-row">
              <span class="cr-label">Pembayaran</span>
              <span class="cr-val">{{ metodeByr }}</span>
            </div>
            <div class="confirm-divider"></div>
            <div v-for="ci in cartItems" :key="ci.id_menu" class="confirm-row item-row">
              <span class="cr-item">{{ ci.nama_menu }} × {{ ci.qty }}</span>
              <span class="cr-val">{{ formatCartTotal(ci) }}</span>
            </div>
            <div class="confirm-divider"></div>
            <div class="confirm-row total-row">
              <span class="cr-label">Total Bayar</span>
              <span class="cr-total">{{ formatHarga(grandTotal.toString()) }}</span>
            </div>
          </div>
        </div>

        <!-- Step Navigation -->
        <div class="nav-bar">
          <ion-button
            v-if="currentStep > 0"
            fill="outline"
            class="nav-btn-back"
            @click="prevStep"
          >
            <ion-icon :icon="chevronBackOutline" slot="start"></ion-icon>
            Kembali
          </ion-button>

          <div class="cart-badge-wrap" v-if="currentStep === 0">
            <div class="cart-badge" v-if="cartItems.length > 0">
              <ion-icon :icon="cartOutline"></ion-icon>
              {{ cartItems.length }} item — {{ formatHarga(grandTotal.toString()) }}
            </div>
          </div>

          <ion-button
            v-if="currentStep < 2"
            class="nav-btn-next"
            @click="nextStep"
            :disabled="currentStep === 0 && cartItems.length === 0"
          >
            Lanjut
            <ion-icon :icon="chevronForwardOutline" slot="end"></ion-icon>
          </ion-button>

          <ion-button
            v-if="currentStep === 2"
            class="nav-btn-submit"
            @click="submitTransaksi"
            :disabled="submitting"
          >
            <ion-icon :icon="checkmarkOutline" slot="start"></ion-icon>
            {{ submitting ? 'Menyimpan...' : 'Simpan Transaksi' }}
          </ion-button>
        </div>
      </div>

      <!-- ══════════ TAB: RIWAYAT ══════════ -->
      <div v-if="activeTab === 'riwayat'">

        <!-- Filter Status -->
        <div class="filter-bar">
          <button
            v-for="st in ['Semua', 'Pending', 'Selesai', 'Batal']"
            :key="st"
            :class="['status-filter', statusFilter === st ? 'active' : '']"
            @click="statusFilter = st"
          >{{ st }}</button>
        </div>

        <!-- Loading -->
        <div v-if="loadingTrx" class="trx-list">
          <div v-for="n in 4" :key="n" class="trx-sk">
            <div class="trx-sk-head"></div>
            <div class="sk-line w60"></div>
            <div class="sk-line w40"></div>
          </div>
        </div>

        <!-- Empty -->
        <div v-else-if="filteredTransaksi.length === 0" class="empty-state">
          <ion-icon :icon="receiptOutline"></ion-icon>
          <p>Belum ada transaksi</p>
        </div>

        <!-- Transaction List -->
        <div v-else class="trx-list">
          <div
            v-for="trx in filteredTransaksi"
            :key="trx.id_tranksaksi"
            class="trx-card"
            @click="openTrxDetail(trx)"
          >
            <div class="trx-head">
              <div class="trx-id">#{{ trx.id_tranksaksi }}</div>
              <div :class="['trx-status', `status-${trx.status?.toLowerCase()}`]">
                {{ trx.status }}
              </div>
            </div>
            <div class="trx-body">
              <div class="trx-info-row">
                <ion-icon :icon="personOutline"></ion-icon>
                <span>{{ trx.nama_kostumer }}</span>
              </div>
              <div class="trx-info-row">
                <ion-icon :icon="gridOutline"></ion-icon>
                <span>Meja {{ trx.no_meja || trx.id_meja }}</span>
              </div>
              <div class="trx-info-row">
                <ion-icon :icon="calendarOutline"></ion-icon>
                <span>{{ formatDate(trx.tanggal_tranksaksi) }}</span>
              </div>
            </div>
            <div class="trx-footer">
              <span class="trx-total">{{ trx.total_bayar }}</span>
              <div class="trx-actions">
                <ion-button
                  v-if="trx.status === 'Pending'"
                  size="small"
                  color="success"
                  @click.stop="updateStatus(trx, 'Selesai')"
                >Selesai</ion-button>
                <ion-button
                  v-if="trx.status === 'Pending'"
                  size="small"
                  color="danger"
                  fill="outline"
                  @click.stop="cancelTrx(trx)"
                >Batal</ion-button>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- ── DETAIL MODAL ── -->
      <ion-modal :is-open="showTrxDetail" @did-dismiss="showTrxDetail = false" class="trx-modal">
        <ion-header>
          <ion-toolbar class="modal-toolbar">
            <ion-title>Detail Transaksi #{{ detailTrx?.id_tranksaksi }}</ion-title>
            <ion-buttons slot="end">
              <ion-button @click="showTrxDetail = false">
                <ion-icon :icon="closeOutline"></ion-icon>
              </ion-button>
            </ion-buttons>
          </ion-toolbar>
        </ion-header>

        <ion-content class="modal-content" v-if="detailTrx">
          <div class="modal-body">
            <div class="detail-status-banner" :class="`banner-${detailTrx.status?.toLowerCase()}`">
              <span>{{ detailTrx.status }}</span>
            </div>

            <div class="detail-info-grid">
              <div class="di-item">
                <span class="di-label">Pelanggan</span>
                <span class="di-val">{{ detailTrx.nama_kostumer }}</span>
              </div>
              <div class="di-item">
                <span class="di-label">Meja</span>
                <span class="di-val">Meja {{ detailTrx.no_meja || detailTrx.id_meja }}</span>
              </div>
              <div class="di-item">
                <span class="di-label">Tanggal</span>
                <span class="di-val">{{ formatDate(detailTrx.tanggal_tranksaksi) }}</span>
              </div>
              <div class="di-item">
                <span class="di-label">Kasir</span>
                <span class="di-val">{{ detailTrx.kasir_name || '-' }}</span>
              </div>
            </div>

            <div class="detail-divider"></div>

            <h4 class="items-heading">Item Pesanan</h4>
            <div v-if="detailTrx.items?.length" class="detail-items">
              <div v-for="it in detailTrx.items" :key="it.id_detailtranksaksi" class="detail-item-row">
                <div class="di-item-info">
                  <div class="di-item-name">{{ it.nama_menu }}</div>
                  <div v-if="it.catatan" class="di-item-note">📝 {{ it.catatan }}</div>
                </div>
                <div class="di-item-right">
                  <div class="di-item-qty">× {{ it.qty }}</div>
                  <div class="di-item-total">{{ it.jml_total }}</div>
                </div>
              </div>
            </div>

            <div class="detail-total-bar">
              <span>Total Bayar</span>
              <span class="dtotal-val">{{ detailTrx.total_bayar }}</span>
            </div>

            <!-- Status Actions -->
            <div v-if="detailTrx.status === 'Pending'" class="modal-actions">
              <ion-button expand="block" color="success" @click="updateStatus(detailTrx, 'Selesai'); showTrxDetail = false">
                <ion-icon :icon="checkmarkCircle" slot="start"></ion-icon>
                Tandai Selesai
              </ion-button>
              <ion-button expand="block" color="danger" fill="outline" @click="cancelTrx(detailTrx); showTrxDetail = false">
                <ion-icon :icon="closeCircle" slot="start"></ion-icon>
                Batalkan Transaksi
              </ion-button>
            </div>
          </div>
        </ion-content>
      </ion-modal>

    </ion-content>
  </ion-page>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue';
import { useRouter, useRoute } from 'vue-router';
import axios from 'axios';
import {
  IonPage, IonHeader, IonToolbar, IonTitle, IonContent,
  IonButtons, IonButton, IonBackButton, IonIcon, IonChip,
  IonSearchbar, IonModal, toastController, alertController
} from '@ionic/vue';
import {
  receiptOutline, refreshOutline, addCircleOutline, listOutline,
  restaurantOutline, addOutline, cartOutline, personOutline, cardOutline,
  gridOutline, peopleOutline, checkmarkOutline, chevronForwardOutline,
  chevronBackOutline, calendarOutline, closeOutline, checkmarkCircle,
  closeCircle
} from 'ionicons/icons';

const router = useRouter();
const route = useRoute();

// Tabs & Steps
const activeTab = ref('buat');
const currentStep = ref(0);
const steps = ['Pilih Menu', 'Detail & Meja', 'Konfirmasi'];

// Menu
const menuList = ref([]);
const kategoriList = ref([]);
const menuSearch = ref('');
const selectedKat = ref(null);
const loadingMenu = ref(true);

// Meja
const mejaList = ref([]);
const loadingMeja = ref(true);
const selectedMeja = ref(null);

// Cart
const cartItems = ref([]);

// Form
const namaKostumer = ref('');
const metodeByr = ref('Cash');
const submitting = ref(false);

// Transaksi History
const transaksiList = ref([]);
const loadingTrx = ref(false);
const statusFilter = ref('Semua');
const showTrxDetail = ref(false);
const detailTrx = ref(null);

// ── Helpers ─────────────────────────────────────────────────────
const isAvailable = (item) => {
  const s = (item.status || '').toLowerCase().trim();
  return s === 'ada' || s === 'tersedia' || s === 'available';
};

const getImgUrl = (foto) => {
  if (!foto) return '';
  if (foto.startsWith('http')) return foto;
  return `http://localhost/api-resto/uploads/${foto}`;
};

const onImgErr = (e) => { e.target.style.display = 'none'; };

const formatHarga = (val) => {
  if (!val) return '-';
  if (typeof val === 'string' && val.toLowerCase().includes('rp')) return val.trim();
  const n = parseInt(val.toString().replace(/\D/g, ''), 10);
  if (isNaN(n)) return val;
  return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 }).format(n);
};

const formatDate = (d) => {
  if (!d) return '-';
  try { return new Date(d).toLocaleDateString('id-ID', { day: '2-digit', month: 'short', year: 'numeric' }); }
  catch { return d; }
};

const getHargaNum = (harga) => {
  return parseInt(harga.toString().replace(/\D/g, ''), 10) || 0;
};

const formatCartTotal = (ci) => {
  const total = getHargaNum(ci.harga) * ci.qty;
  return formatHarga(total.toString());
};

const grandTotal = computed(() => {
  return cartItems.value.reduce((sum, ci) => sum + getHargaNum(ci.harga) * ci.qty, 0);
});

// ── Filters ─────────────────────────────────────────────────────
const filteredMenuItems = computed(() => {
  return menuList.value.filter(m => {
    const q = menuSearch.value.toLowerCase();
    const matchQ = m.nama_menu?.toLowerCase().includes(q) || m.deskripsi?.toLowerCase().includes(q);
    const matchKat = selectedKat.value === null || parseInt(m.id_kategori) === parseInt(selectedKat.value);
    return matchQ && matchKat;
  });
});

const filteredTransaksi = computed(() => {
  if (statusFilter.value === 'Semua') return transaksiList.value;
  return transaksiList.value.filter(t => t.status === statusFilter.value);
});

// ── Cart ─────────────────────────────────────────────────────────
const getCartQty = (id_menu) => {
  const ci = cartItems.value.find(c => c.id_menu === id_menu);
  return ci ? ci.qty : 0;
};

const addToCart = (item) => {
  if (!isAvailable(item)) return;
  const existing = cartItems.value.find(c => c.id_menu === item.id_menu);
  if (existing) {
    existing.qty++;
  } else {
    cartItems.value.push({ ...item, qty: 1, catatan: '' });
  }
};

const removeFromCart = (item) => {
  const idx = cartItems.value.findIndex(c => c.id_menu === item.id_menu);
  if (idx === -1) return;
  if (cartItems.value[idx].qty > 1) {
    cartItems.value[idx].qty--;
  } else {
    cartItems.value.splice(idx, 1);
  }
};

const increaseCartItem = (ci) => { ci.qty++; };
const decreaseCartItem = (ci) => {
  if (ci.qty > 1) ci.qty--;
  else cartItems.value = cartItems.value.filter(c => c.id_menu !== ci.id_menu);
};

// ── Meja ──────────────────────────────────────────────────────────
const getMejaClass = (meja) => {
  if (selectedMeja.value?.id_meja === meja.id_meja) return 'mini-selected';
  if (meja.status === 'Terisi') return 'mini-occupied';
  if (meja.status === 'Reservasi') return 'mini-reserved';
  return 'mini-available';
};

const getMejaLabel = (status) => {
  if (status === 'Terisi') return 'Digunakan';
  if (status === 'Reservasi') return 'Reservasi';
  return 'Kosong';
};

const pickMeja = (meja) => {
  if (meja.status === 'Terisi') {
    showToast('Meja sedang digunakan', 'warning');
    return;
  }
  selectedMeja.value = selectedMeja.value?.id_meja === meja.id_meja ? null : meja;
};

// ── Steps ────────────────────────────────────────────────────────
const nextStep = () => {
  if (currentStep.value === 0 && cartItems.value.length === 0) return;
  currentStep.value++;
};

const prevStep = () => {
  if (currentStep.value > 0) currentStep.value--;
};

// ── Submit ───────────────────────────────────────────────────────
const submitTransaksi = async () => {
  if (!namaKostumer.value.trim()) { showToast('Masukkan nama pelanggan', 'warning'); return; }
  if (!selectedMeja.value) { showToast('Pilih meja terlebih dahulu', 'warning'); return; }
  if (cartItems.value.length === 0) { showToast('Keranjang kosong', 'warning'); return; }

  const user = JSON.parse(localStorage.getItem('user') || '{}');
  submitting.value = true;

  const payload = {
    nama_kostumer: namaKostumer.value,
    total_bayar: `Rp. ${grandTotal.value.toLocaleString('id-ID')}`,
    status: 'Pending',
    id_user: user.id_user || user.id,
    id_meja: selectedMeja.value.id_meja,
    metode_byr: metodeByr.value,
    items: cartItems.value.map(ci => ({
      id_menu: ci.id_menu,
      qty: ci.qty,
      catatan: ci.catatan || '',
      status: 'Pending',
      jml_total: `Rp. ${(getHargaNum(ci.harga) * ci.qty).toLocaleString('id-ID')}`
    }))
  };

  try {
    const res = await axios.post('http://localhost/api-resto/transaksi.php', payload);
    if (res.data.status === 'success') {
      showToast('Transaksi berhasil disimpan!', 'success');
      // Reset
      cartItems.value = [];
      namaKostumer.value = '';
      selectedMeja.value = null;
      metodeByr.value = 'Cash';
      currentStep.value = 0;
      activeTab.value = 'riwayat';
      loadTransaksi();
    } else {
      showToast('Gagal menyimpan transaksi', 'danger');
    }
  } catch {
    showToast('Error koneksi server', 'danger');
  } finally {
    submitting.value = false;
  }
};

// ── Status Update ─────────────────────────────────────────────────
const updateStatus = async (trx, newStatus) => {
  try {
    const res = await axios.put('http://localhost/api-resto/transaksi.php', {
      id_tranksaksi: trx.id_tranksaksi,
      status: newStatus
    });
    if (res.data.status === 'success') {
      showToast(`Transaksi ${newStatus.toLowerCase()}`, 'success');
      loadTransaksi();
    }
  } catch {
    showToast('Gagal update status', 'danger');
  }
};

const cancelTrx = async (trx) => {
  const alert = await alertController.create({
    header: 'Batalkan Transaksi?',
    message: 'Stok menu akan dikembalikan dan meja dibebaskan.',
    buttons: [
      { text: 'Tidak', role: 'cancel' },
      {
        text: 'Ya, Batalkan',
        handler: async () => {
          try {
            const res = await axios.delete('http://localhost/api-resto/transaksi.php', {
              data: { id_tranksaksi: trx.id_tranksaksi }
            });
            if (res.data.status === 'success') {
              showToast('Transaksi dibatalkan', 'success');
              loadTransaksi();
            }
          } catch {
            showToast('Gagal membatalkan', 'danger');
          }
        }
      }
    ]
  });
  await alert.present();
};

const openTrxDetail = (trx) => {
  detailTrx.value = trx;
  showTrxDetail.value = true;
};

// ── Load Data ────────────────────────────────────────────────────
const loadMenus = async () => {
  loadingMenu.value = true;
  try {
    const res = await axios.get('http://localhost/api-resto/menu.php');
    if (res.data.status === 'success') {
      menuList.value = res.data.data;
      const katMap = {};
      res.data.data.forEach(m => {
        if (m.id_kategori && m.nama_kategori && !katMap[m.id_kategori]) {
          katMap[m.id_kategori] = { id_kategori: parseInt(m.id_kategori), nama_kategori: m.nama_kategori };
        }
      });
      kategoriList.value = Object.values(katMap);
    }
  } catch { showToast('Gagal memuat menu', 'danger'); }
  finally { loadingMenu.value = false; }
};

const loadMejaData = async () => {
  loadingMeja.value = true;
  try {
    const res = await axios.get('http://localhost/api-resto/meja.php');
    if (res.data.status === 'success') mejaList.value = res.data.data;
  } catch { }
  finally { loadingMeja.value = false; }
};

const loadTransaksi = async () => {
  loadingTrx.value = true;
  try {
    const res = await axios.get('http://localhost/api-resto/transaksi.php');
    if (res.data.status === 'success') transaksiList.value = res.data.data;
  } catch { showToast('Gagal memuat riwayat', 'danger'); }
  finally { loadingTrx.value = false; }
};

const showToast = async (message, color = 'dark') => {
  const toast = await toastController.create({ message, duration: 2000, color, position: 'top' });
  await toast.present();
};

onMounted(() => {
  const user = JSON.parse(localStorage.getItem('user') || '{}');
  if (!user.id_user && !user.id) { router.replace('/login'); return; }

  loadMenus();
  loadMejaData();
  loadTransaksi();

  // Pre-fill meja if coming from MejaPage
  if (route.query.id_meja) {
    selectedMeja.value = {
      id_meja: route.query.id_meja,
      'no.meja': route.query.no_meja,
      kapasitas: route.query.kapasitas,
      status: 'Kosong'
    };
  }
});
</script>

<style scoped>
/* ================================================================
   WESTERN FAST FOOD THEME — TransaksiPage
   ================================================================ */

.trx-toolbar {
  --background: #B94A00;
  --color: #ffffff;
}

.tab-toolbar {
  --background: #FFF0E6;
  border-bottom: 3px solid #E8520A;
  --min-height: 52px;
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

/* Page Tabs */
.page-tabs {
  display: flex;
  gap: 0;
  padding: 8px 16px;
}

.page-tab {
  flex: 1;
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 6px;
  padding: 7px 0;
  border: none;
  border-bottom: 3px solid transparent;
  background: transparent;
  font-size: 13px;
  font-weight: 700;
  font-family: 'Georgia', serif;
  color: #C4845A;
  cursor: pointer;
  transition: all 0.2s;
  text-transform: uppercase;
  letter-spacing: 0.5px;
}

.page-tab.active {
  color: #B94A00;
  border-bottom-color: #E8520A;
}

/* Content */
.trx-content { --background: #FFF8F2; }

/* ── Step Bar ── */
.step-bar {
  display: flex;
  align-items: center;
  justify-content: center;
  padding: 16px 20px;
  background: #ffffff;
  border-bottom: 1.5px solid #f0d5c0;
  gap: 0;
}

.step-item {
  display: flex;
  align-items: center;
  gap: 6px;
  position: relative;
}

.step-circle {
  width: 30px;
  height: 30px;
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 12px;
  font-weight: 800;
  font-family: 'Georgia', serif;
  background: #f0d5c0;
  color: #C4845A;
  border: 2px solid #e0c0a0;
  transition: all 0.3s;
  flex-shrink: 0;
}

.step-item.done .step-circle {
  background: #E8520A;
  color: #fff;
  border-color: #B94A00;
}

.step-label {
  font-size: 10px;
  font-weight: 700;
  color: #C4845A;
  text-transform: uppercase;
  letter-spacing: 0.5px;
  white-space: nowrap;
}

.step-item.done .step-label { color: #B94A00; }

.step-line {
  width: 24px;
  height: 2px;
  background: #e0c0a0;
  margin: 0 6px;
  flex-shrink: 0;
  transition: background 0.3s;
}
.step-line.done { background: #E8520A; }

/* ── Sections ── */
.step-section {
  padding: 16px;
  padding-bottom: 100px;
}

.section-header {
  margin-bottom: 14px;
}

.section-title {
  font-size: 20px;
  font-weight: 800;
  color: #3D1C00;
  margin: 0 0 4px;
  font-family: 'Georgia', serif;
}

.section-sub {
  font-size: 12px;
  color: #C4845A;
  margin: 0;
}

/* Searchbar */
.custom-searchbar {
  --background: #FFF3EC;
  --color: #3D1C00;
  --placeholder-color: #C4845A;
  --icon-color: #E8520A;
  --border-radius: 12px;
  margin-bottom: 8px;
}

/* Category chips */
.cat-scroll {
  display: flex;
  gap: 8px;
  overflow-x: auto;
  scrollbar-width: none;
  padding: 4px 0 10px;
}
.cat-scroll::-webkit-scrollbar { display: none; }

.cat-chip {
  flex-shrink: 0;
  font-size: 11px;
  font-weight: 700;
  font-family: 'Georgia', serif;
  text-transform: uppercase;
  cursor: pointer;
  --background: #fff;
  --color: #7A3B10;
  border: 1.5px solid #e8c0a0;
}

.cat-chip.active {
  --background: #E8520A;
  --color: #fff;
  border-color: #B94A00;
}

/* Menu List Items */
.menu-list-items {
  display: flex;
  flex-direction: column;
  gap: 8px;
}

.menu-sk {
  display: flex;
  align-items: center;
  gap: 12px;
  background: #fff;
  border-radius: 12px;
  padding: 12px;
  border: 1.5px solid #f0d5c0;
  animation: pulse 1.4s ease-in-out infinite;
}

.sk-img {
  width: 64px;
  height: 64px;
  border-radius: 10px;
  background: #fce5d4;
  flex-shrink: 0;
}

.sk-body { flex: 1; display: flex; flex-direction: column; gap: 6px; }
.sk-btn { width: 36px; height: 36px; border-radius: 50%; background: #fce5d4; }

.sk-line {
  height: 10px;
  border-radius: 5px;
  background: #fce5d4;
}
.sk-line.w40 { width: 40%; }
.sk-line.w60 { width: 60%; }
.sk-line.w70 { width: 70%; }

@keyframes pulse {
  0%, 100% { opacity: 1; }
  50% { opacity: 0.55; }
}

.menu-row {
  display: flex;
  align-items: center;
  gap: 12px;
  background: #ffffff;
  border-radius: 12px;
  padding: 10px;
  border: 1.5px solid #f0d0b0;
  border-left: 4px solid #E8520A;
  transition: box-shadow 0.2s;
  animation: fadeIn 0.3s ease both;
}

@keyframes fadeIn {
  from { opacity: 0; transform: translateY(6px); }
  to { opacity: 1; transform: translateY(0); }
}

.menu-row.row-unavail { opacity: 0.55; border-left-color: #C4845A; }

.row-img-wrap {
  position: relative;
  width: 64px;
  height: 64px;
  border-radius: 10px;
  overflow: hidden;
  background: #fce5d4;
  flex-shrink: 0;
}

.row-img {
  width: 100%;
  height: 100%;
  object-fit: cover;
}

.row-img-ph {
  width: 100%;
  height: 100%;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 24px;
  color: rgba(185,74,0,0.25);
}

.row-img-overlay {
  position: absolute;
  inset: 0;
  background: rgba(61,28,0,0.65);
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 9px;
  font-weight: 900;
  color: #FF6B6B;
  letter-spacing: 1.5px;
}

.row-info { flex: 1; min-width: 0; }
.row-kat {
  font-size: 9px;
  font-weight: 800;
  color: #B94A00;
  text-transform: uppercase;
  letter-spacing: 0.8px;
  margin-bottom: 2px;
}
.row-name {
  font-size: 14px;
  font-weight: 700;
  color: #3D1C00;
  font-family: 'Georgia', serif;
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
}
.row-price {
  font-size: 13px;
  font-weight: 800;
  color: #B94A00;
  margin-top: 2px;
  font-family: 'Georgia', serif;
}

.row-actions { flex-shrink: 0; }

.add-btn {
  width: 36px;
  height: 36px;
  border-radius: 50%;
  background: #E8520A;
  color: #fff;
  border: none;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 20px;
  cursor: pointer;
  transition: all 0.2s;
  box-shadow: 0 3px 10px rgba(232,82,10,0.35);
}

.add-btn:disabled {
  background: #e0c0a0;
  box-shadow: none;
  cursor: not-allowed;
}

.add-btn:hover:not(:disabled) {
  background: #B94A00;
  transform: scale(1.1);
}

.qty-control {
  display: flex;
  align-items: center;
  gap: 4px;
  background: #FFF0E6;
  border-radius: 20px;
  padding: 3px 6px;
  border: 1.5px solid #f0d0b0;
}

.qty-control.small { gap: 2px; }

.qty-btn {
  width: 26px;
  height: 26px;
  border-radius: 50%;
  border: none;
  background: #E8520A;
  color: #fff;
  font-size: 16px;
  font-weight: 800;
  cursor: pointer;
  display: flex;
  align-items: center;
  justify-content: center;
  line-height: 1;
  transition: background 0.15s;
}

.qty-btn.minus { background: #3D1C00; }
.qty-btn:hover { filter: brightness(1.1); }

.qty-val {
  font-size: 14px;
  font-weight: 800;
  color: #3D1C00;
  font-family: 'Georgia', serif;
  min-width: 20px;
  text-align: center;
}

/* ── Form Card ── */
.form-card {
  background: #ffffff;
  border-radius: 16px;
  padding: 16px;
  border: 1.5px solid #f0d0b0;
  margin-bottom: 16px;
  display: flex;
  flex-direction: column;
  gap: 14px;
}

.form-group {
  display: flex;
  flex-direction: column;
  gap: 6px;
}

.form-label {
  display: flex;
  align-items: center;
  gap: 6px;
  font-size: 11px;
  font-weight: 800;
  color: #7A3B10;
  text-transform: uppercase;
  letter-spacing: 0.5px;
}

.form-input {
  width: 100%;
  padding: 10px 14px;
  border: 1.5px solid #f0d0b0;
  border-radius: 10px;
  font-size: 14px;
  font-family: 'Georgia', serif;
  color: #3D1C00;
  background: #FFF8F2;
  outline: none;
  transition: border-color 0.2s;
  box-sizing: border-box;
}

.form-input:focus { border-color: #E8520A; }

/* Pay Options */
.pay-options {
  display: flex;
  gap: 8px;
}

.pay-btn {
  flex: 1;
  padding: 8px;
  border: 1.5px solid #f0d0b0;
  border-radius: 10px;
  background: #FFF8F2;
  font-size: 12px;
  font-weight: 700;
  font-family: 'Georgia', serif;
  color: #7A3B10;
  cursor: pointer;
  transition: all 0.2s;
}

.pay-btn.active {
  background: #3D1C00;
  color: #FFD580;
  border-color: #3D1C00;
}

/* Meja Mini Grid */
.meja-mini-grid {
  display: grid;
  grid-template-columns: repeat(4, 1fr);
  gap: 8px;
}

.meja-mini-sk {
  height: 60px;
  border-radius: 10px;
  background: #fce5d4;
  animation: pulse 1.4s ease-in-out infinite;
}

.meja-mini {
  border: 2px solid;
  border-radius: 10px;
  padding: 6px;
  background: #fff;
  cursor: pointer;
  transition: all 0.2s;
  display: flex;
  flex-direction: column;
  align-items: center;
  gap: 2px;
}

.meja-mini:hover { transform: scale(1.04); }

.meja-num {
  font-size: 16px;
  font-weight: 800;
  color: #3D1C00;
  font-family: 'Georgia', serif;
  line-height: 1;
}

.meja-kap {
  display: flex;
  align-items: center;
  gap: 2px;
  font-size: 9px;
  color: #7A3B10;
}

.meja-st {
  font-size: 8px;
  font-weight: 700;
  text-transform: uppercase;
  letter-spacing: 0.3px;
}

.mini-available { border-color: #3D1C00; }
.mini-available .meja-st { color: #1E8A4C; }

.mini-selected {
  border-color: #1E8A4C;
  background: rgba(30,138,76,0.08);
  box-shadow: 0 0 0 2px rgba(30,138,76,0.3);
}
.mini-selected .meja-st { color: #1E8A4C; }

.mini-occupied {
  border-color: #5B8DD9;
  background: rgba(91,141,217,0.05);
  opacity: 0.7;
  cursor: not-allowed;
}
.mini-occupied .meja-st { color: #2B5CB0; }

.mini-reserved {
  border-color: #D4A017;
  background: rgba(212,160,23,0.05);
}
.mini-reserved .meja-st { color: #9A6800; }

/* Cart */
.cart-section {
  background: #ffffff;
  border-radius: 16px;
  padding: 16px;
  border: 1.5px solid #f0d0b0;
}

.cart-title {
  display: flex;
  align-items: center;
  gap: 8px;
  font-size: 15px;
  font-weight: 800;
  color: #3D1C00;
  margin: 0 0 12px;
  font-family: 'Georgia', serif;
}

.cart-empty {
  text-align: center;
  padding: 24px;
  color: #C4845A;
  display: flex;
  flex-direction: column;
  align-items: center;
  gap: 8px;
}

.cart-empty ion-icon { font-size: 32px; opacity: 0.4; }

.cart-list { display: flex; flex-direction: column; gap: 8px; margin-bottom: 12px; }

.cart-row {
  display: flex;
  align-items: flex-start;
  gap: 10px;
  padding: 10px;
  background: #FFF8F2;
  border-radius: 10px;
  border: 1.5px solid #f0d5c0;
}

.cart-row-info { flex: 1; min-width: 0; }
.cart-name {
  font-size: 13px;
  font-weight: 700;
  color: #3D1C00;
  font-family: 'Georgia', serif;
}
.cart-price-unit { font-size: 11px; color: #7A3B10; margin: 2px 0; }

.cart-note {
  width: 100%;
  padding: 4px 8px;
  border: 1.5px solid #f0d0b0;
  border-radius: 6px;
  font-size: 11px;
  color: #5A2A00;
  background: #fff;
  outline: none;
  box-sizing: border-box;
  margin-top: 4px;
}
.cart-note:focus { border-color: #E8520A; }

.cart-row-right {
  display: flex;
  flex-direction: column;
  align-items: flex-end;
  gap: 6px;
  flex-shrink: 0;
}

.cart-sub {
  font-size: 13px;
  font-weight: 800;
  color: #B94A00;
  font-family: 'Georgia', serif;
}

.total-bar {
  display: flex;
  align-items: center;
  justify-content: space-between;
  padding: 12px 0 0;
  border-top: 2px solid #f0d0b0;
}

.total-label {
  font-size: 14px;
  font-weight: 700;
  color: #7A3B10;
  text-transform: uppercase;
  letter-spacing: 0.5px;
  font-family: 'Georgia', serif;
}

.total-val {
  font-size: 20px;
  font-weight: 800;
  color: #B94A00;
  font-family: 'Georgia', serif;
}

/* ── Confirm Card ── */
.confirm-card {
  background: #ffffff;
  border-radius: 16px;
  padding: 18px;
  border: 1.5px solid #f0d0b0;
}

.confirm-row {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 8px 0;
}

.cr-label {
  font-size: 12px;
  color: #7A3B10;
  text-transform: uppercase;
  letter-spacing: 0.5px;
  font-weight: 600;
}
.cr-val {
  font-size: 13px;
  font-weight: 700;
  color: #3D1C00;
  font-family: 'Georgia', serif;
}

.item-row .cr-item {
  font-size: 12px;
  color: #5A2A00;
  flex: 1;
}

.confirm-divider {
  height: 1.5px;
  background: #f0d5c0;
  margin: 4px 0;
}

.total-row { padding-top: 12px; }
.cr-total {
  font-size: 20px;
  font-weight: 800;
  color: #B94A00;
  font-family: 'Georgia', serif;
}

/* ── Nav Bar ── */
.nav-bar {
  position: fixed;
  bottom: 0;
  left: 0;
  right: 0;
  background: #ffffff;
  border-top: 2px solid #f0d0b0;
  padding: 12px 16px;
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 10px;
  z-index: 100;
  box-shadow: 0 -4px 20px rgba(185,74,0,0.1);
}

.nav-btn-back {
  --color: #7A3B10;
  --border-color: #f0d0b0;
  font-weight: 700;
  font-family: 'Georgia', serif;
}

.nav-btn-next {
  --background: #E8520A;
  --color: #fff;
  font-weight: 800;
  font-family: 'Georgia', serif;
  flex: 1;
}

.nav-btn-submit {
  --background: #1E8A4C;
  --color: #fff;
  font-weight: 800;
  font-family: 'Georgia', serif;
  flex: 1;
}

.cart-badge-wrap { flex: 1; }
.cart-badge {
  display: flex;
  align-items: center;
  gap: 6px;
  font-size: 12px;
  font-weight: 700;
  color: #B94A00;
  font-family: 'Georgia', serif;
  background: #FFF0E6;
  padding: 6px 10px;
  border-radius: 10px;
  border: 1.5px solid #f0d0b0;
}

/* ── Riwayat Tab ── */
.filter-bar {
  display: flex;
  gap: 8px;
  padding: 12px 16px;
  background: #ffffff;
  border-bottom: 1.5px solid #f0d5c0;
  overflow-x: auto;
  scrollbar-width: none;
}
.filter-bar::-webkit-scrollbar { display: none; }

.status-filter {
  flex-shrink: 0;
  padding: 6px 14px;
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

.status-filter.active {
  background: #3D1C00;
  color: #FFD580;
  border-color: #3D1C00;
}

.trx-list {
  padding: 16px;
  display: flex;
  flex-direction: column;
  gap: 10px;
}

.trx-sk {
  background: #fff;
  border-radius: 14px;
  padding: 16px;
  border: 1.5px solid #f0d5c0;
  display: flex;
  flex-direction: column;
  gap: 8px;
  animation: pulse 1.4s ease-in-out infinite;
}

.trx-sk-head {
  height: 14px;
  border-radius: 6px;
  background: #fce5d4;
  width: 50%;
}

.empty-state {
  display: flex;
  flex-direction: column;
  align-items: center;
  padding: 60px 20px;
  color: #C4845A;
  gap: 12px;
}
.empty-state ion-icon { font-size: 48px; opacity: 0.35; }

.trx-card {
  background: #ffffff;
  border-radius: 14px;
  border: 1.5px solid #f0d0b0;
  border-left: 4px solid #E8520A;
  overflow: hidden;
  cursor: pointer;
  transition: all 0.2s;
  animation: fadeIn 0.3s ease both;
}

.trx-card:hover {
  transform: translateX(4px);
  box-shadow: 0 4px 16px rgba(185,74,0,0.12);
}

.trx-head {
  display: flex;
  align-items: center;
  justify-content: space-between;
  padding: 10px 14px 6px;
}

.trx-id {
  font-size: 13px;
  font-weight: 800;
  color: #3D1C00;
  font-family: 'Georgia', serif;
}

.trx-status {
  font-size: 10px;
  font-weight: 800;
  padding: 3px 10px;
  border-radius: 10px;
  text-transform: uppercase;
  letter-spacing: 0.5px;
}

.status-pending { background: rgba(212,160,23,0.15); color: #9A6800; }
.status-selesai { background: rgba(30,138,76,0.12); color: #1E8A4C; }
.status-batal { background: rgba(192,57,43,0.1); color: #C0392B; }

.trx-body {
  padding: 4px 14px 8px;
  display: flex;
  flex-direction: column;
  gap: 3px;
}

.trx-info-row {
  display: flex;
  align-items: center;
  gap: 6px;
  font-size: 12px;
  color: #5A2A00;
}

.trx-info-row ion-icon { font-size: 14px; color: #C4845A; }

.trx-footer {
  display: flex;
  align-items: center;
  justify-content: space-between;
  padding: 8px 14px 10px;
  border-top: 1.5px solid #f0d5c0;
  background: #FFF8F2;
}

.trx-total {
  font-size: 16px;
  font-weight: 800;
  color: #B94A00;
  font-family: 'Georgia', serif;
}

.trx-actions {
  display: flex;
  gap: 6px;
}

/* ── Detail Modal ── */
.trx-modal {
  --height: 85%;
  --border-radius: 20px 20px 0 0;
}

.modal-toolbar {
  --background: #B94A00;
  --color: #ffffff;
}

.modal-content { --background: #FFF8F2; }

.modal-body { padding: 16px; }

.detail-status-banner {
  text-align: center;
  padding: 10px;
  border-radius: 10px;
  font-size: 14px;
  font-weight: 800;
  text-transform: uppercase;
  letter-spacing: 1px;
  font-family: 'Georgia', serif;
  margin-bottom: 16px;
}

.banner-pending { background: rgba(212,160,23,0.15); color: #9A6800; }
.banner-selesai { background: rgba(30,138,76,0.12); color: #1E8A4C; }
.banner-batal { background: rgba(192,57,43,0.1); color: #C0392B; }

.detail-info-grid {
  display: grid;
  grid-template-columns: repeat(2, 1fr);
  gap: 10px;
  margin-bottom: 16px;
}

.di-item {
  background: #fff;
  border-radius: 10px;
  padding: 10px 12px;
  border: 1.5px solid #f0d5c0;
  display: flex;
  flex-direction: column;
  gap: 3px;
}

.di-label {
  font-size: 10px;
  color: #C4845A;
  text-transform: uppercase;
  letter-spacing: 0.5px;
  font-weight: 600;
}

.di-val {
  font-size: 13px;
  font-weight: 700;
  color: #3D1C00;
  font-family: 'Georgia', serif;
}

.detail-divider {
  height: 2px;
  background: linear-gradient(90deg, #E8520A, transparent);
  margin: 12px 0;
  border-radius: 2px;
}

.items-heading {
  font-size: 14px;
  font-weight: 800;
  color: #7A3B10;
  text-transform: uppercase;
  letter-spacing: 0.5px;
  margin: 0 0 10px;
  font-family: 'Georgia', serif;
}

.detail-items {
  display: flex;
  flex-direction: column;
  gap: 6px;
  margin-bottom: 12px;
}

.detail-item-row {
  display: flex;
  justify-content: space-between;
  align-items: flex-start;
  gap: 10px;
  padding: 8px 10px;
  background: #fff;
  border-radius: 8px;
  border: 1px solid #f0d5c0;
}

.di-item-info { flex: 1; }
.di-item-name { font-size: 13px; font-weight: 700; color: #3D1C00; font-family: 'Georgia', serif; }
.di-item-note { font-size: 11px; color: #7A3B10; margin-top: 2px; }

.di-item-right {
  display: flex;
  flex-direction: column;
  align-items: flex-end;
  gap: 2px;
}
.di-item-qty { font-size: 11px; color: #C4845A; }
.di-item-total { font-size: 13px; font-weight: 800; color: #B94A00; font-family: 'Georgia', serif; }

.detail-total-bar {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 12px;
  background: #FFF0E6;
  border-radius: 10px;
  border: 1.5px solid #f0d0b0;
  margin-bottom: 16px;
  font-size: 14px;
  font-weight: 700;
  color: #7A3B10;
  font-family: 'Georgia', serif;
}

.dtotal-val {
  font-size: 20px;
  font-weight: 800;
  color: #B94A00;
}

.modal-actions {
  display: flex;
  flex-direction: column;
  gap: 8px;
}
</style>