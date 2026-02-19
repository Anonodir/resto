<template>
  <ion-page>
    <ion-header>
      <ion-toolbar>
        <ion-buttons slot="start">
          <ion-back-button default-href="/dashboard"></ion-back-button>
        </ion-buttons>
        <ion-title>Menu Management</ion-title>
      </ion-toolbar>
    </ion-header>
    
    <ion-content class="ion-padding">
      <ion-segment v-model="filterKategori" @ionChange="filterMenu">
        <ion-segment-button value="all">
          <ion-label>Semua</ion-label>
        </ion-segment-button>
        <ion-segment-button value="1">
          <ion-label>Makanan</ion-label>
        </ion-segment-button>
        <ion-segment-button value="3">
          <ion-label>Snack</ion-label>
        </ion-segment-button>
        <ion-segment-button value="2">
          <ion-label>Minuman</ion-label>
        </ion-segment-button>
        <ion-segment-button value="4">
          <ion-label>Other</ion-label>
        </ion-segment-button>
      </ion-segment>

      <ion-button expand="block" @click="openAddModal" class="ion-margin-top">
        <ion-icon slot="start" :icon="addOutline"></ion-icon>
        Tambah Menu
      </ion-button>

      <ion-list>
        <ion-item-sliding v-for="menu in filteredMenuList" :key="menu.id_menu">
          <ion-item>
            <ion-thumbnail slot="start" v-if="menu.foto">
              <img :src="menu.foto" @error="handleImageError" />
            </ion-thumbnail>
            <ion-label>
              <h2>{{ menu.nama_menu }}</h2>
              <p>{{ menu.nama_kategori }} - {{ menu.harga }}</p>
              <p class="ion-text-wrap">{{ menu.deskripsi }}</p>
              <div class="stok-badges">
                <ion-badge :color="menu.stok > 5 ? 'success' : 'danger'">
                  Stok: {{ menu.stok }}
                </ion-badge>
                <ion-badge :color="menu.status === 'Ada' ? 'success' : 'medium'">
                  {{ menu.status }}
                </ion-badge>
              </div>
              <p v-if="menu.last_update" class="update-info">
                <small>Update: {{ formatDate(menu.last_update) }} ({{ menu.last_porsi }} porsi)</small>
              </p>
            </ion-label>
          </ion-item>
          
          <ion-item-options side="end">
            <ion-item-option color="warning" @click="openUpdateStokModal(menu)">
              <ion-icon slot="icon-only" :icon="refreshOutline"></ion-icon>
            </ion-item-option>
            <ion-item-option color="primary" @click="openEditModal(menu)">
              <ion-icon slot="icon-only" :icon="createOutline"></ion-icon>
            </ion-item-option>
            <ion-item-option color="danger" @click="confirmDelete(menu.id_menu)">
              <ion-icon slot="icon-only" :icon="trashOutline"></ion-icon>
            </ion-item-option>
          </ion-item-options>
        </ion-item-sliding>
      </ion-list>

      <ion-modal :is-open="isModalOpen" @didDismiss="closeModal">
        <ion-header>
          <ion-toolbar>
            <ion-title>{{ isEditMode ? 'Edit Menu' : 'Tambah Menu' }}</ion-title>
            <ion-buttons slot="end">
              <ion-button @click="closeModal">Tutup</ion-button>
            </ion-buttons>
          </ion-toolbar>
        </ion-header>
        
        <ion-content class="ion-padding">
          <ion-list>
            <ion-item>
              <ion-input 
                label="Nama Menu" 
                label-placement="floating"
                v-model="formData.nama_menu"
                placeholder="Masukkan nama menu"
              ></ion-input>
            </ion-item>
            
            <ion-item>
              <ion-select 
                label="Kategori" 
                label-placement="floating"
                v-model="formData.id_kategori"
                placeholder="Pilih kategori"
              >
                <ion-select-option v-for="kat in kategoris" :key="kat.id_kategori" :value="kat.id_kategori">
                  {{ kat.nama_kategori }}
                </ion-select-option>
              </ion-select>
            </ion-item>
            
            <ion-item>
              <ion-input 
                label="Harga (contoh: Rp. 25000)" 
                label-placement="floating"
                v-model="formData.harga"
                placeholder="Masukkan harga"
              ></ion-input>
            </ion-item>

            <ion-item>
              <ion-select 
                label="Status" 
                label-placement="floating"
                v-model="formData.status"
              >
                <ion-select-option value="Ada">Ada</ion-select-option>
                <ion-select-option value="Habis">Habis</ion-select-option>
              </ion-select>
            </ion-item>

            <ion-item>
              <ion-input 
                label="Stok Awal" 
                label-placement="floating"
                type="number"
                v-model="formData.stok"
                placeholder="Jumlah porsi"
              ></ion-input>
            </ion-item>

            <ion-item>
              <ion-input 
                label="URL Foto" 
                label-placement="floating"
                v-model="formData.foto"
                placeholder="https://example.com/image.jpg"
              ></ion-input>
            </ion-item>
            
            <ion-item>
              <ion-textarea 
                label="Deskripsi" 
                label-placement="floating"
                v-model="formData.deskripsi"
                placeholder="Masukkan deskripsi menu"
                :rows="4"
              ></ion-textarea>
            </ion-item>
          </ion-list>
          
          <ion-button 
            expand="block" 
            @click="saveMenu"
            class="ion-margin-top"
          >
            {{ isEditMode ? 'Update' : 'Simpan' }}
          </ion-button>
        </ion-content>
      </ion-modal>

      <ion-modal :is-open="isStokModalOpen" @didDismiss="closeStokModal">
        <ion-header>
          <ion-toolbar>
            <ion-title>Update Stok Harian</ion-title>
            <ion-buttons slot="end">
              <ion-button @click="closeStokModal">Tutup</ion-button>
            </ion-buttons>
          </ion-toolbar>
        </ion-header>
        
        <ion-content class="ion-padding">
          <h3>{{ selectedMenu?.nama_menu }}</h3>
          <p>Stok saat ini: <strong>{{ selectedMenu?.stok }}</strong></p>
          
          <ion-item>
            <ion-input 
              label="Jumlah Porsi Hari Ini" 
              label-placement="floating"
              type="number"
              v-model="stokBaru"
              placeholder="Masukkan jumlah porsi"
            ></ion-input>
          </ion-item>
          
          <ion-button 
            expand="block" 
            @click="updateStok"
            class="ion-margin-top"
          >
            Simpan Update Stok
          </ion-button>

          <div class="ion-margin-top" v-if="stokHistory.length > 0">
            <h4>History Update Stok</h4>
            <ion-list>
              <ion-item v-for="update in stokHistory" :key="update.id_update">
                <ion-label>
                  <h3>{{ formatDate(update.tgl_update) }}</h3>
                  <p>{{ update.jml_porsi }} porsi</p>
                </ion-label>
              </ion-item>
            </ion-list>
          </div>
        </ion-content>
      </ion-modal>

      <ion-toast
        :is-open="toast.show"
        :message="toast.message"
        :duration="2000"
        :color="toast.color"
        @didDismiss="toast.show = false"
      ></ion-toast>

      <ion-loading
        :is-open="loading"
        message="Memproses..."
      ></ion-loading>
    </ion-content>
  </ion-page>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue';
import axios from 'axios';
import {
  IonPage, IonHeader, IonToolbar, IonTitle, IonContent,
  IonButton, IonButtons, IonBackButton, IonList, IonItem,
  IonLabel, IonIcon, IonModal, IonInput, IonTextarea,
  IonSelect, IonSelectOption, IonItemSliding, IonItemOptions,
  IonItemOption, IonBadge, IonThumbnail, IonSegment,
  IonSegmentButton, IonToast, IonLoading, alertController
} from '@ionic/vue';
import { addOutline, createOutline, trashOutline, refreshOutline } from 'ionicons/icons';

// API Base URL
const API_BASE = 'http://localhost/api-resto';

// Data menu dari database
const menuList = ref([]);
const kategoris = ref([]);
const filterKategori = ref('all');

// State untuk modal
const isModalOpen = ref(false);
const isEditMode = ref(false);
const isStokModalOpen = ref(false);
const selectedMenu = ref(null);
const stokBaru = ref(0);
const stokHistory = ref([]);
const loading = ref(false);
const toast = ref({
  show: false,
  message: '',
  color: 'success'
});

const formData = ref({
  id_menu: null,
  nama_menu: '',
  id_kategori: 1,
  harga: '',
  deskripsi: '',
  status: 'Ada',
  stok: 0,
  foto: ''
});

// Computed - Filter menu berdasarkan kategori
const filteredMenuList = computed(() => {
  if (filterKategori.value === 'all') {
    return menuList.value;
  }
  // Filter berdasarkan ID kategori (1=Makanan, 2=Minuman, 3=Snack)
  return menuList.value.filter(m => m.id_kategori == filterKategori.value);
});

// Load Menu dari Database
const loadMenu = async () => {
  try {
    const res = await axios.get(`${API_BASE}/menu.php`);
    if (res.data.status === 'success') {
      menuList.value = res.data.data;
    }
  } catch (err) {
    showToast('Gagal memuat data menu', 'danger');
    console.error(err);
  }
};

// Load Kategori dari Database
const loadKategori = async () => {
  try {
    const res = await axios.get(`${API_BASE}/kategori.php`);
    if (res.data.status === 'success') {
      kategoris.value = res.data.data;
    }
  } catch (err) {
    console.error(err);
  }
};

// Filter menu
const filterMenu = () => {
  // Filtering sudah di-handle oleh computed property
};

// Fungsi buka modal tambah
const openAddModal = () => {
  isEditMode.value = false;
  formData.value = {
    id_menu: null,
    nama_menu: '',
    id_kategori: 1,
    harga: '',
    deskripsi: '',
    status: 'Ada',
    stok: 0,
    foto: ''
  };
  isModalOpen.value = true;
};

// Fungsi buka modal edit
const openEditModal = (menu) => {
  isEditMode.value = true;
  formData.value = { ...menu };
  isModalOpen.value = true;
};

// Fungsi tutup modal
const closeModal = () => {
  isModalOpen.value = false;
};

// Fungsi simpan menu (CREATE atau UPDATE)
const saveMenu = async () => {
  // Validasi
  if (!formData.value.nama_menu || !formData.value.harga) {
    showToast('Nama menu dan harga wajib diisi', 'warning');
    return;
  }

  loading.value = true;
  try {
    const method = isEditMode.value ? 'PUT' : 'POST';
    const res = await axios({
      method,
      url: `${API_BASE}/menu.php`,
      data: formData.value
    });
    
    if (res.data.status === 'success') {
      showToast(res.data.message, 'success');
      closeModal();
      loadMenu(); // Reload data
    } else {
      showToast(res.data.message, 'danger');
    }
  } catch (err) {
    showToast('Gagal menyimpan menu', 'danger');
    console.error(err);
  } finally {
    loading.value = false;
  }
};

// Fungsi konfirmasi hapus
const confirmDelete = async (id) => {
  const alert = await alertController.create({
    header: 'Konfirmasi',
    message: 'Yakin ingin menghapus menu ini?',
    buttons: [
      {
        text: 'Batal',
        role: 'cancel'
      },
      {
        text: 'Hapus',
        handler: () => deleteMenu(id)
      }
    ]
  });
  await alert.present();
};

// Fungsi hapus menu (DELETE)
const deleteMenu = async (id) => {
  loading.value = true;
  try {
    const res = await axios.delete(`${API_BASE}/menu.php`, {
      data: { id_menu: id }
    });
    
    if (res.data.status === 'success') {
      showToast(res.data.message, 'success');
      loadMenu(); // Reload data
    } else {
      showToast(res.data.message, 'danger');
    }
  } catch (err) {
    showToast('Gagal menghapus menu', 'danger');
    console.error(err);
  } finally {
    loading.value = false;
  }
};

// Fungsi buka modal update stok
const openUpdateStokModal = async (menu) => {
  selectedMenu.value = menu;
  stokBaru.value = menu.stok;
  isStokModalOpen.value = true;
  
  // Load history update stok
  try {
    const res = await axios.get(`${API_BASE}/update_stok.php?id_menu=${menu.id_menu}`);
    if (res.data.status === 'success') {
      stokHistory.value = res.data.data;
    }
  } catch (err) {
    console.error(err);
  }
};

// Fungsi tutup modal stok
const closeStokModal = () => {
  isStokModalOpen.value = false;
  selectedMenu.value = null;
  stokHistory.value = [];
};

// Fungsi update stok harian
const updateStok = async () => {
  // Allow 0, tapi tidak boleh minus
  if (stokBaru.value === null || stokBaru.value < 0) {
    showToast('Jumlah porsi tidak valid', 'warning');
    return;
  }

  loading.value = true;
  try {
    const res = await axios.post(`${API_BASE}/update_stok.php`, {
      id_menu: selectedMenu.value.id_menu,
      jml_porsi: stokBaru.value
    });
    
    if (res.data.status === 'success') {
      // Cek apakah stok 0 untuk memberikan notifikasi khusus
      if (parseInt(stokBaru.value) === 0) {
          showToast('Stok habis! Status otomatis diperbarui.', 'warning');
      } else {
          showToast(res.data.message, 'success');
      }
      
      closeStokModal();
      loadMenu(); // Reload data penting agar status terbaru terambil dari DB
    } else {
      showToast(res.data.message, 'danger');
    }
  } catch (err) {
    showToast('Gagal update stok', 'danger');
    console.error(err);
  } finally {
    loading.value = false;
  }
};

// Helper: Show toast
const showToast = (message, color = 'success') => {
  toast.value = {
    show: true,
    message,
    color
  };
};

// Helper: Format tanggal
const formatDate = (dateStr) => {
  if (!dateStr) return '-';
  const date = new Date(dateStr);
  return date.toLocaleDateString('id-ID', {
    day: '2-digit',
    month: 'short',
    year: 'numeric'
  });
};

// Helper: Handle image error
const handleImageError = (e) => {
  e.target.src = 'https://via.placeholder.com/80x80?text=No+Image';
};

// Load data saat component dimount
onMounted(() => {
  loadMenu();
  loadKategori();
});
</script>

<style scoped>
ion-item-sliding {
  margin-bottom: 8px;
}

.stok-badges {
  display: flex;
  gap: 8px;
  margin-top: 8px;
}

.update-info {
  margin-top: 4px;
  color: #666;
  font-style: italic;
}

ion-thumbnail {
  width: 80px;
  height: 80px;
}

ion-thumbnail img {
  object-fit: cover;
  border-radius: 8px;
}
</style>