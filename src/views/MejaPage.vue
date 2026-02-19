<template>
  <ion-page>
    <ion-header>
      <ion-toolbar class="meja-toolbar">
        <ion-buttons slot="start">
          <ion-back-button default-href="/dashboard"></ion-back-button>
        </ion-buttons>
        <ion-title>
          <span class="toolbar-title">
            <ion-icon :icon="businessOutline" class="title-icon"></ion-icon>
            Pilih Meja
          </span>
        </ion-title>
        <ion-buttons slot="end">
          <ion-button @click="loadAll" class="refresh-btn">
            <ion-icon :icon="refreshOutline"></ion-icon>
          </ion-button>
        </ion-buttons>
      </ion-toolbar>

      <ion-toolbar class="floor-toolbar">
        <div class="floor-tabs">
          <button
            v-for="lt in ['Lantai 1', 'Lantai 2', 'Lantai 3']"
            :key="lt"
            :class="['floor-tab', selectedLantai === lt ? 'active' : '']"
            @click="selectedLantai = lt"
          >{{ lt }}</button>
        </div>
      </ion-toolbar>
    </ion-header>

    <ion-content class="meja-content">

      <!-- Legend -->
      <div class="legend-bar">
        <div class="legend-item"><div class="legend-box available"></div><span>Tersedia</span></div>
        <div class="legend-item"><div class="legend-box selected"></div><span>Terpilih</span></div>
        <div class="legend-item"><div class="legend-box occupied"></div><span>Digunakan</span></div>
        <div class="legend-item"><div class="legend-box reserved"></div><span>Direservasi</span></div>
      </div>

      <!-- Stats -->
      <div class="stats-bar">
        <div class="stat-item">
          <span class="stat-number">{{ mejaList.length }}</span>
          <span class="stat-label">Total Meja</span>
        </div>
        <div class="stat-divider"></div>
        <div class="stat-item">
          <span class="stat-number">{{ mejaKosong }}</span>
          <span class="stat-label">Tersedia</span>
        </div>
        <div class="stat-divider"></div>
        <div class="stat-item">
          <span class="stat-number">{{ mejaTerisi }}</span>
          <span class="stat-label">Terisi</span>
        </div>
      </div>

      <!-- Loading -->
      <div v-if="isLoading" class="meja-grid">
        <div v-for="n in 8" :key="n" class="meja-skeleton">
          <div class="sk-line w60"></div>
          <div class="sk-line w40"></div>
          <div class="sk-line w80"></div>
        </div>
      </div>

      <!-- Meja Grid -->
      <div v-else class="meja-grid">
        <div
          v-for="(meja, idx) in mejaList"
          :key="meja.id_meja"
          :class="['meja-card', getMejaClass(meja)]"
          :style="{ animationDelay: `${idx * 60}ms` }"
          @click="onMejaClick(meja)"
        >
          <div class="card-corner tl"></div>
          <div class="card-corner tr"></div>
          <div class="card-corner bl"></div>
          <div class="card-corner br"></div>

          <div class="meja-header">
            <h3 class="meja-name">Meja {{ meja['no.meja'] }}</h3>
            <div class="kapasitas-badge">
              <ion-icon :icon="peopleOutline"></ion-icon>
              {{ meja.kapasitas }}
            </div>
          </div>

          <div class="meja-body">
            <div class="status-chip" :class="getStatusChipClass(meja.status)">
              <ion-icon :icon="getStatusIcon(meja.status)" size="small"></ion-icon>
              {{ getMejaStatusLabel(meja.status) }}
            </div>

            <!-- Mini transaksi info jika terisi -->
            <div v-if="meja.status === 'Terisi' && getMejaTrx(meja.id_meja)" class="trx-preview">
              <div class="trx-prev-name">{{ getMejaTrx(meja.id_meja).nama_kostumer }}</div>
              <div class="trx-prev-total">{{ getMejaTrx(meja.id_meja).total_bayar }}</div>
            </div>
          </div>

          <div v-if="selectedMeja?.id_meja === meja.id_meja" class="selected-check">
            <ion-icon :icon="checkmarkCircle"></ion-icon> Terpilih
          </div>

          <div v-if="meja.status === 'Terisi'" class="manage-hint">
            <ion-icon :icon="settingsOutline"></ion-icon> Kelola
          </div>
        </div>
      </div>

      <!-- Confirm bar (meja kosong/terpilih) -->
      <div class="bottom-bar" v-if="selectedMeja && selectedMeja.status !== 'Terisi'">
        <div class="selected-info">
          <ion-icon :icon="restaurantOutline"></ion-icon>
          <div>
            <span class="selected-label">Meja Dipilih</span>
            <span class="selected-val">Meja {{ selectedMeja['no.meja'] }} — {{ selectedMeja.kapasitas }} Kursi</span>
          </div>
        </div>
        <ion-button class="confirm-btn" @click="confirmMeja">
          <ion-icon :icon="checkmarkOutline" slot="start"></ion-icon>
          Konfirmasi
        </ion-button>
      </div>

    </ion-content>

    <!-- ═══════════════════════════════════════════════
         MODAL: Kelola Meja Terisi
    ═══════════════════════════════════════════════ -->
    <ion-modal :is-open="showModal" @did-dismiss="showModal = false" class="occupied-modal">
      <ion-header>
        <ion-toolbar class="modal-toolbar">
          <ion-title class="modal-title">
            🪑 Meja {{ modalMeja?.['no.meja'] }} — Sedang Digunakan
          </ion-title>
          <ion-buttons slot="end">
            <ion-button @click="showModal = false">
              <ion-icon :icon="closeOutline"></ion-icon>
            </ion-button>
          </ion-buttons>
        </ion-toolbar>
      </ion-header>

      <ion-content class="modal-content">
        <div class="modal-body" v-if="modalMeja">

          <!-- Info meja -->
          <div class="table-info-card">
            <div class="ti-icon"><ion-icon :icon="businessOutline"></ion-icon></div>
            <div class="ti-text">
              <div class="ti-name">Meja {{ modalMeja['no.meja'] }}</div>
              <div class="ti-cap">Kapasitas {{ modalMeja.kapasitas }} orang</div>
            </div>
            <div class="ti-badge">Terisi</div>
          </div>

          <!-- Ada transaksi aktif -->
          <div v-if="modalTrx">
            <h4 class="section-title">
              <ion-icon :icon="receiptOutline"></ion-icon> Transaksi Aktif
            </h4>

            <div class="trx-card">
              <div class="td-row">
                <span class="td-label">ID</span>
                <span class="td-val mono">#{{ modalTrx.id_tranksaksi }}</span>
              </div>
              <div class="td-row">
                <span class="td-label">Pelanggan</span>
                <span class="td-val">{{ modalTrx.nama_kostumer }}</span>
              </div>
              <div class="td-row">
                <span class="td-label">Tanggal</span>
                <span class="td-val">{{ formatDate(modalTrx.tanggal_tranksaksi) }}</span>
              </div>
              <div class="td-row">
                <span class="td-label">Status</span>
                <span :class="['td-status', `st-${modalTrx.status?.toLowerCase()}`]">
                  {{ modalTrx.status }}
                </span>
              </div>

              <div class="td-divider"></div>

              <!-- Item pesanan -->
              <div v-if="modalTrx.items?.length" class="items-list">
                <div v-for="item in modalTrx.items" :key="item.id_detailtranksaksi" class="item-row">
                  <span class="item-name">{{ item.nama_menu }}</span>
                  <span class="item-qty">× {{ item.qty }}</span>
                  <span class="item-total">{{ item.jml_total }}</span>
                </div>
              </div>

              <div class="td-total-row">
                <span class="td-total-label">Total</span>
                <span class="td-total-val">{{ modalTrx.total_bayar }}</span>
              </div>
            </div>

            <!-- Aksi -->
            <div class="action-buttons">
              <ion-button
                expand="block"
                class="btn-selesai"
                :disabled="actionLoading"
                @click="selesaikan"
              >
                <ion-icon :icon="checkmarkCircleOutline" slot="start"></ion-icon>
                {{ actionLoading ? 'Memproses...' : '✅  Selesai & Bebaskan Meja' }}
              </ion-button>

              <ion-button
                expand="block"
                fill="outline"
                class="btn-batal"
                :disabled="actionLoading"
                @click="batalkan"
              >
                <ion-icon :icon="closeCircleOutline" slot="start"></ion-icon>
                ❌  Batalkan Transaksi
              </ion-button>
            </div>
          </div>

          <!-- Tidak ada transaksi aktif (data inkonsisten) -->
          <div v-else class="no-trx">
            <ion-icon :icon="warningOutline"></ion-icon>
            <p>Tidak ada transaksi aktif. Meja mungkin belum dibebaskan.</p>
            <ion-button expand="block" class="btn-force" :disabled="actionLoading" @click="paksakanKosong">
              <ion-icon :icon="lockOpenOutline" slot="start"></ion-icon>
              Bebaskan Meja Manual
            </ion-button>
          </div>

        </div>
      </ion-content>
    </ion-modal>

  </ion-page>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue';
import { useRouter } from 'vue-router';
import axios from 'axios';
import {
  IonPage, IonHeader, IonToolbar, IonTitle, IonContent,
  IonButtons, IonButton, IonBackButton, IonIcon, IonModal,
  toastController, alertController
} from '@ionic/vue';
import {
  businessOutline, refreshOutline, peopleOutline, checkmarkCircle,
  lockClosedOutline, checkmarkOutline, timeOutline, settingsOutline,
  restaurantOutline, receiptOutline, closeOutline,
  checkmarkCircleOutline, closeCircleOutline, warningOutline, lockOpenOutline
} from 'ionicons/icons';

const API = 'http://localhost/api-resto';
const router = useRouter();

// ── State ────────────────────────────────────────────────
const mejaList      = ref([]);
const transaksiList = ref([]);
const isLoading     = ref(true);
const selectedMeja  = ref(null);
const selectedLantai = ref('Lantai 1');

const showModal    = ref(false);
const modalMeja    = ref(null);
const modalTrx     = ref(null);
const actionLoading = ref(false);

// ── Computed ─────────────────────────────────────────────
const mejaKosong = computed(() => mejaList.value.filter(m => m.status === 'Kosong').length);
const mejaTerisi = computed(() => mejaList.value.filter(m => m.status === 'Terisi').length);

/** Cari transaksi Pending milik meja ini */
const getMejaTrx = (id_meja) =>
  transaksiList.value.find(
    t => parseInt(t.id_meja) === parseInt(id_meja) && t.status === 'Pending'
  ) || null;

// ── Helpers ───────────────────────────────────────────────
const getMejaClass = (meja) => {
  if (selectedMeja.value?.id_meja === meja.id_meja) return 'card-selected';
  if (meja.status === 'Terisi')   return 'card-occupied';
  if (meja.status === 'Reservasi') return 'card-reserved';
  return 'card-available';
};

const getStatusChipClass = (s) =>
  s === 'Terisi' ? 'chip-occupied' : s === 'Reservasi' ? 'chip-reserved' : 'chip-available';

const getStatusIcon = (s) =>
  s === 'Terisi' ? lockClosedOutline : s === 'Reservasi' ? timeOutline : checkmarkCircle;

const getMejaStatusLabel = (s) =>
  s === 'Terisi' ? 'Digunakan' : s === 'Reservasi' ? 'Direservasi' : 'Tersedia';

const formatDate = (d) => {
  if (!d) return '-';
  try { return new Date(d).toLocaleDateString('id-ID', { day: '2-digit', month: 'short', year: 'numeric' }); }
  catch { return d; }
};

const toast = async (msg, color = 'dark') => {
  const t = await toastController.create({ message: msg, duration: 2500, color, position: 'top' });
  await t.present();
};

// ── Click handler ─────────────────────────────────────────
const onMejaClick = (meja) => {
  if (meja.status === 'Terisi') {
    // Buka modal kelola
    modalMeja.value  = meja;
    modalTrx.value   = getMejaTrx(meja.id_meja);
    showModal.value  = true;
    return;
  }
  // Toggle pilih meja kosong
  selectedMeja.value = selectedMeja.value?.id_meja === meja.id_meja ? null : meja;
};

const confirmMeja = () => {
  if (!selectedMeja.value) return;
  router.push({
    path: '/transaksi',
    query: {
      id_meja:  selectedMeja.value.id_meja,
      no_meja:  selectedMeja.value['no.meja'],
      kapasitas: selectedMeja.value.kapasitas
    }
  });
};

// ── Modal actions ─────────────────────────────────────────
const selesaikan = async () => {
  if (!modalTrx.value) return;
  const alert = await alertController.create({
    header: 'Selesaikan Transaksi?',
    message: `Tandai #${modalTrx.value.id_tranksaksi} selesai dan bebaskan meja?`,
    buttons: [
      { text: 'Batal', role: 'cancel' },
      {
        text: 'Ya, Selesaikan',
        handler: async () => {
          actionLoading.value = true;
          try {
            const res = await axios.put(`${API}/transaksi.php`, {
              id_tranksaksi: modalTrx.value.id_tranksaksi,
              status: 'Selesai'
            });
            if (res.data.status === 'success') {
              toast('Transaksi selesai! Meja dibebaskan.', 'success');
              showModal.value = false;
              await loadAll();
            } else {
              toast('Gagal: ' + res.data.message, 'danger');
            }
          } catch { toast('Error koneksi server', 'danger'); }
          finally { actionLoading.value = false; }
        }
      }
    ]
  });
  await alert.present();
};

const batalkan = async () => {
  if (!modalTrx.value) return;
  const alert = await alertController.create({
    header: 'Batalkan Transaksi?',
    message: 'Stok akan dikembalikan dan meja dibebaskan.',
    buttons: [
      { text: 'Tidak', role: 'cancel' },
      {
        text: 'Ya, Batalkan',
        handler: async () => {
          actionLoading.value = true;
          try {
            const res = await axios.delete(`${API}/transaksi.php`, {
              data: { id_tranksaksi: modalTrx.value.id_tranksaksi }
            });
            if (res.data.status === 'success') {
              toast('Transaksi dibatalkan. Meja dibebaskan.', 'success');
              showModal.value = false;
              await loadAll();
            } else {
              toast('Gagal: ' + res.data.message, 'danger');
            }
          } catch { toast('Error koneksi server', 'danger'); }
          finally { actionLoading.value = false; }
        }
      }
    ]
  });
  await alert.present();
};

const paksakanKosong = async () => {
  if (!modalMeja.value) return;
  actionLoading.value = true;
  try {
    const res = await axios.put(`${API}/meja.php`, {
      id_meja:   modalMeja.value.id_meja,
      no_meja:   modalMeja.value['no.meja'],
      status:    'Kosong',
      kapasitas: modalMeja.value.kapasitas
    });
    if (res.data.status === 'success') {
      toast('Meja dibebaskan.', 'success');
      showModal.value = false;
      await loadAll();
    }
  } catch { toast('Error koneksi server', 'danger'); }
  finally { actionLoading.value = false; }
};

// ── Data loading ──────────────────────────────────────────
const loadAll = async () => {
  isLoading.value = true;
  try {
    const [mejaRes, trxRes] = await Promise.all([
      axios.get(`${API}/meja.php`),
      axios.get(`${API}/transaksi.php`)
    ]);
    if (mejaRes.data.status === 'success') mejaList.value = mejaRes.data.data;
    if (trxRes.data.status  === 'success') transaksiList.value = trxRes.data.data;
  } catch { toast('Gagal memuat data', 'danger'); }
  finally { isLoading.value = false; }
};

onMounted(() => {
  const user = JSON.parse(localStorage.getItem('user') || '{}');
  if (!user.id_user && !user.id) { router.replace('/login'); return; }
  loadAll();
});
</script>

<style scoped>
/* ─── Toolbar ─────────────────────────────────────────── */
.meja-toolbar  { --background: #B94A00; --color: #fff; }
.floor-toolbar { --background: #FFF0E6; --min-height: 50px; border-bottom: 3px solid #E8520A; }

.toolbar-title { display:flex; align-items:center; gap:8px; font-family:'Georgia',serif; font-weight:700; font-size:17px; }
.title-icon { font-size:22px; color:#FFD580; }
.refresh-btn { color:#FFD580; }

.floor-tabs { display:flex; gap:4px; padding:8px 16px; }
.floor-tab  { padding:6px 20px; border:none; border-bottom:3px solid transparent; background:transparent; font-size:13px; font-weight:700; font-family:'Georgia',serif; color:#C4845A; cursor:pointer; transition:all .2s; text-transform:uppercase; letter-spacing:.5px; }
.floor-tab.active { color:#B94A00; border-bottom-color:#E8520A; }

/* ─── Content ──────────────────────────────────────────── */
.meja-content { --background: #FFF8F2; }

/* ─── Legend ───────────────────────────────────────────── */
.legend-bar { display:flex; align-items:center; justify-content:center; gap:16px; padding:10px 16px; background:#fff; border-bottom:1.5px solid #f0d5c0; flex-wrap:wrap; }
.legend-item { display:flex; align-items:center; gap:6px; font-size:11px; font-weight:600; color:#7A3B10; }
.legend-box  { width:16px; height:16px; border-radius:4px; border:2.5px solid; }
.legend-box.available { border-color:#3D1C00; background:#fff; }
.legend-box.selected  { border-color:#1E8A4C; background:rgba(30,138,76,.1); }
.legend-box.occupied  { border-color:#5B8DD9; background:rgba(91,141,217,.1); }
.legend-box.reserved  { border-color:#D4A017; background:rgba(212,160,23,.1); }

/* ─── Stats ────────────────────────────────────────────── */
.stats-bar { display:flex; align-items:center; justify-content:center; background:linear-gradient(135deg,#B94A00,#E8520A,#FF6B1A); padding:12px 20px; }
.stat-item  { flex:1; text-align:center; display:flex; flex-direction:column; gap:2px; }
.stat-number{ font-size:22px; font-weight:800; color:#FFD580; font-family:'Georgia',serif; text-shadow:0 1px 4px rgba(0,0,0,.3); }
.stat-label { font-size:10px; color:rgba(255,255,255,.8); text-transform:uppercase; letter-spacing:1px; font-weight:600; }
.stat-divider{ width:1px; height:28px; background:rgba(255,255,255,.3); margin:0 12px; }

/* ─── Grid ─────────────────────────────────────────────── */
.meja-grid { display:grid; grid-template-columns:repeat(2,1fr); gap:12px; padding:16px; padding-bottom:100px; }
@media(min-width:600px){ .meja-grid{ grid-template-columns:repeat(3,1fr); } }

/* ─── Skeleton ─────────────────────────────────────────── */
.meja-skeleton { background:#fff; border-radius:14px; padding:16px; height:110px; display:flex; flex-direction:column; gap:8px; border:1.5px solid #f0d5c0; animation:pulse 1.4s ease-in-out infinite; }
.sk-line { height:10px; border-radius:5px; background:#fce5d4; }
.sk-line.w40{ width:40%; } .sk-line.w60{ width:60%; } .sk-line.w80{ width:80%; }
@keyframes pulse{ 0%,100%{ opacity:1; } 50%{ opacity:.55; } }

/* ─── Card ─────────────────────────────────────────────── */
.meja-card { position:relative; border-radius:14px; padding:12px; border:2.5px solid #3D1C00; background:#fff; cursor:pointer; transition:all .2s ease; animation:cardIn .4s ease both; overflow:hidden; min-height:90px; }
@keyframes cardIn{ from{ opacity:0; transform:scale(.92); } to{ opacity:1; transform:scale(1); } }

.card-corner { position:absolute; width:10px; height:10px; border-color:inherit; border-style:solid; }
.card-corner.tl { top:3px;    left:3px;  border-width:2px 0 0 2px; }
.card-corner.tr { top:3px;    right:3px; border-width:2px 2px 0 0; }
.card-corner.bl { bottom:3px; left:3px;  border-width:0 0 2px 2px; }
.card-corner.br { bottom:3px; right:3px; border-width:0 2px 2px 0; }

.card-available { border-color:#3D1C00; }
.card-available:hover { transform:translateY(-3px); box-shadow:0 10px 24px rgba(61,28,0,.15); border-color:#E8520A; }
.card-selected  { border-color:#1E8A4C; background:rgba(30,138,76,.06); box-shadow:0 0 0 2px rgba(30,138,76,.3); transform:translateY(-2px); }
.card-occupied  { border-color:#5B8DD9; background:rgba(91,141,217,.04); }
.card-occupied:hover  { transform:translateY(-2px); box-shadow:0 8px 20px rgba(91,141,217,.2); border-color:#2B5CB0; }
.card-reserved  { border-color:#D4A017; background:rgba(212,160,23,.04); cursor:default; }

.meja-header { display:flex; align-items:center; justify-content:space-between; margin-bottom:6px; }
.meja-name   { font-size:15px; font-weight:800; color:#3D1C00; margin:0; font-family:'Georgia',serif; }

.kapasitas-badge { display:flex; align-items:center; gap:4px; font-size:11px; font-weight:700; color:#7A3B10; background:#FFF0E6; padding:2px 7px; border-radius:10px; border:1px solid #f0d0b0; }

.status-chip { display:inline-flex; align-items:center; gap:4px; font-size:10px; font-weight:800; padding:3px 9px; border-radius:20px; text-transform:uppercase; letter-spacing:.5px; }
.chip-available { background:rgba(30,138,76,.12);  color:#1E8A4C; border:1px solid rgba(30,138,76,.25); }
.chip-occupied  { background:rgba(91,141,217,.12); color:#2B5CB0; border:1px solid rgba(91,141,217,.25); }
.chip-reserved  { background:rgba(212,160,23,.12); color:#9A6800; border:1px solid rgba(212,160,23,.25); }

/* Mini preview transaksi di card terisi */
.trx-preview { margin-top:5px; padding:4px 8px; background:rgba(91,141,217,.08); border-radius:6px; border-left:3px solid #5B8DD9; }
.trx-prev-name  { font-size:10px; font-weight:700; color:#2B5CB0; white-space:nowrap; overflow:hidden; text-overflow:ellipsis; }
.trx-prev-total { font-size:10px; font-weight:800; color:#B94A00; font-family:'Georgia',serif; }

.selected-check { position:absolute; top:8px; right:8px; display:flex; align-items:center; gap:3px; font-size:9px; font-weight:800; color:#1E8A4C; background:rgba(30,138,76,.15); padding:2px 7px; border-radius:10px; }
.manage-hint    { position:absolute; top:8px; right:8px; display:flex; align-items:center; gap:3px; font-size:9px; font-weight:800; color:#2B5CB0; background:rgba(91,141,217,.15); padding:2px 7px; border-radius:10px; }

/* ─── Bottom Bar ───────────────────────────────────────── */
.bottom-bar { position:fixed; bottom:0; left:0; right:0; background:#fff; border-top:2px solid #f0d0b0; padding:12px 16px; display:flex; align-items:center; justify-content:space-between; gap:12px; z-index:100; box-shadow:0 -4px 20px rgba(185,74,0,.12); animation:slideUp .3s ease; }
@keyframes slideUp{ from{ transform:translateY(100%); } to{ transform:translateY(0); } }
.selected-info { display:flex; align-items:center; gap:10px; flex:1; min-width:0; }
.selected-info ion-icon { font-size:24px; color:#E8520A; }
.selected-label { display:block; font-size:10px; color:#C4845A; text-transform:uppercase; letter-spacing:.5px; font-weight:600; }
.selected-val   { display:block; font-size:13px; font-weight:800; color:#3D1C00; font-family:'Georgia',serif; }
.confirm-btn { --background:#1E8A4C; --color:#fff; --border-radius:10px; font-weight:800; font-family:'Georgia',serif; flex-shrink:0; }

/* ─── MODAL ────────────────────────────────────────────── */
.occupied-modal { --height:82%; --border-radius:20px 20px 0 0; }
.modal-toolbar  { --background:#2B5CB0; --color:#fff; }
.modal-title    { font-family:'Georgia',serif; font-size:15px; }
.modal-content  { --background:#FFF8F2; }
.modal-body     { padding:16px; }

.table-info-card { display:flex; align-items:center; gap:12px; background:#fff; border-radius:14px; padding:14px; border:2px solid #5B8DD9; margin-bottom:16px; }
.ti-icon  { font-size:32px; color:#2B5CB0; }
.ti-text  { flex:1; }
.ti-name  { font-size:17px; font-weight:800; color:#3D1C00; font-family:'Georgia',serif; }
.ti-cap   { font-size:12px; color:#7A3B10; }
.ti-badge { font-size:10px; font-weight:800; padding:4px 10px; border-radius:10px; background:rgba(91,141,217,.15); color:#2B5CB0; text-transform:uppercase; }

.section-title { display:flex; align-items:center; gap:6px; font-size:14px; font-weight:800; color:#3D1C00; margin:0 0 10px; font-family:'Georgia',serif; }

/* Transaksi card dalam modal */
.trx-card { background:#fff; border-radius:14px; padding:14px; border:1.5px solid #f0d0b0; margin-bottom:14px; }
.td-row   { display:flex; justify-content:space-between; align-items:center; padding:7px 0; border-bottom:1px solid #fce5d4; }
.td-label { font-size:11px; color:#C4845A; text-transform:uppercase; letter-spacing:.4px; font-weight:600; }
.td-val   { font-size:13px; font-weight:700; color:#3D1C00; font-family:'Georgia',serif; }
.td-val.mono { font-family:monospace; }

.td-status { font-size:10px; font-weight:800; padding:3px 9px; border-radius:10px; text-transform:uppercase; }
.st-pending { background:rgba(212,160,23,.15); color:#9A6800; }
.st-selesai { background:rgba(30,138,76,.12);  color:#1E8A4C; }
.st-batal   { background:rgba(192,57,43,.1);   color:#C0392B; }

.td-divider { height:1.5px; background:#f0d5c0; margin:8px 0; }

.items-list { display:flex; flex-direction:column; gap:5px; margin-bottom:8px; }
.item-row   { display:flex; align-items:center; gap:8px; font-size:12px; padding:3px 0; }
.item-name  { flex:1; color:#5A2A00; }
.item-qty   { color:#C4845A; }
.item-total { font-weight:800; color:#B94A00; font-family:'Georgia',serif; }

.td-total-row   { display:flex; justify-content:space-between; align-items:center; padding-top:10px; border-top:2px solid #f0d0b0; margin-top:4px; }
.td-total-label { font-size:13px; font-weight:700; color:#7A3B10; text-transform:uppercase; }
.td-total-val   { font-size:20px; font-weight:800; color:#B94A00; font-family:'Georgia',serif; }

/* Action buttons */
.action-buttons { display:flex; flex-direction:column; gap:10px; }
.btn-selesai { --background:#1E8A4C; --color:#fff; --border-radius:12px; font-weight:800; font-family:'Georgia',serif; }
.btn-batal   { --color:#C0392B; --border-color:#C0392B; --border-radius:12px; font-weight:800; font-family:'Georgia',serif; }

/* No transaction */
.no-trx { display:flex; flex-direction:column; align-items:center; gap:12px; padding:32px 20px; text-align:center; }
.no-trx ion-icon { font-size:40px; color:#D4A017; }
.no-trx p { margin:0; font-size:13px; color:#7A3B10; }
.btn-force { --background:#D4A017; --color:#fff; --border-radius:12px; font-weight:800; }
</style>