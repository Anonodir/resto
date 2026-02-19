<template>
  <ion-page>
    <ion-header>
      <ion-toolbar>
        <ion-buttons slot="start">
          <ion-back-button default-href="/dashboard"></ion-back-button>
        </ion-buttons>
        <ion-title>Manajemen Kategori</ion-title>
      </ion-toolbar>
    </ion-header>

    <ion-content class="ion-padding">
      <ion-button expand="block" @click="openModal(false)" class="ion-margin-bottom">
        <ion-icon slot="start" :icon="addOutline"></ion-icon>
        Tambah Kategori
      </ion-button>

      <div v-if="loading" class="ion-text-center ion-padding">
        <ion-spinner></ion-spinner>
      </div>

      <ion-list v-else>
        <ion-item-sliding v-for="item in kategoriList" :key="item.id_kategori">
          <ion-item>
            <ion-label>
              <h2>{{ item.nama_kategori }}</h2>
            </ion-label>
            <ion-button fill="clear" slot="end" @click="openModal(true, item)">
              <ion-icon :icon="createOutline" slot="icon-only"></ion-icon>
            </ion-button>
          </ion-item>

          <ion-item-options side="end">
            <ion-item-option color="danger" @click="confirmDelete(item)">
              <ion-icon slot="icon-only" :icon="trashOutline"></ion-icon>
            </ion-item-option>
          </ion-item-options>
        </ion-item-sliding>
      </ion-list>

      <ion-modal :is-open="isModalOpen" @didDismiss="isModalOpen = false">
        <ion-header>
          <ion-toolbar>
            <ion-title>{{ isEdit ? 'Edit Kategori' : 'Tambah Kategori' }}</ion-title>
            <ion-buttons slot="end">
              <ion-button @click="isModalOpen = false">Tutup</ion-button>
            </ion-buttons>
          </ion-toolbar>
        </ion-header>
        <ion-content class="ion-padding">
          <ion-item>
            <ion-input
              label="Nama Kategori"
              label-placement="floating"
              v-model="form.nama_kategori"
              placeholder="Contoh: Makanan Berat"
            ></ion-input>
          </ion-item>
          <ion-button expand="block" class="ion-margin-top" @click="saveKategori">
            Simpan
          </ion-button>
        </ion-content>
      </ion-modal>

      <ion-toast
        :is-open="toast.show"
        :message="toast.msg"
        :color="toast.color"
        :duration="2000"
        @didDismiss="toast.show = false"
      ></ion-toast>
    </ion-content>
  </ion-page>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import axios from 'axios';
import { 
  IonPage, IonHeader, IonToolbar, IonTitle, IonContent, IonButtons, 
  IonBackButton, IonButton, IonIcon, IonList, IonItem, IonLabel, 
  IonItemSliding, IonItemOptions, IonItemOption, IonModal, IonInput, 
  IonToast, IonSpinner, alertController 
} from '@ionic/vue';
import { addOutline, trashOutline, createOutline } from 'ionicons/icons';

const API_URL = 'http://localhost/api-resto/kategori.php';
const kategoriList = ref([]);
const loading = ref(false);
const isModalOpen = ref(false);
const isEdit = ref(false);
const form = ref({ id_kategori: null, nama_kategori: '' });
const toast = ref({ show: false, msg: '', color: 'success' });

// Load Data
const loadKategori = async () => {
  loading.value = true;
  try {
    const res = await axios.get(API_URL);
    if(res.data.status === 'success') {
      kategoriList.value = res.data.data;
    }
  } catch (e) {
    showToast('Gagal memuat data', 'danger');
  } finally {
    loading.value = false;
  }
};

// Buka Modal (Tambah/Edit)
const openModal = (editMode, data = null) => {
  isEdit.value = editMode;
  if (editMode && data) {
    form.value = { ...data };
  } else {
    form.value = { id_kategori: null, nama_kategori: '' };
  }
  isModalOpen.value = true;
};

// Simpan Data
const saveKategori = async () => {
  if(!form.value.nama_kategori) {
    showToast('Nama kategori harus diisi', 'warning');
    return;
  }

  try {
    let res;
    if(isEdit.value) {
      // Update
      res = await axios.put(API_URL, form.value);
    } else {
      // Create
      res = await axios.post(API_URL, form.value);
    }

    if(res.data.status === 'success') {
      showToast(res.data.message, 'success');
      isModalOpen.value = false;
      loadKategori();
    } else {
      showToast(res.data.message, 'danger');
    }
  } catch (e) {
    showToast('Terjadi kesalahan sistem', 'danger');
  }
};

// Konfirmasi Hapus
const confirmDelete = async (item) => {
  const alert = await alertController.create({
    header: 'Konfirmasi Hapus',
    message: `Yakin ingin menghapus kategori <strong>${item.nama_kategori}</strong>?`,
    buttons: [
      { text: 'Batal', role: 'cancel' },
      { text: 'Hapus', role: 'destructive', handler: () => deleteKategori(item.id_kategori) }
    ]
  });
  await alert.present();
};

// Fungsi Hapus
const deleteKategori = async (id) => {
  try {
    // Axios delete dengan body data JSON
    const res = await axios.delete(API_URL, { data: { id_kategori: id } });
    
    if(res.data.status === 'success') {
      showToast(res.data.message, 'success');
      loadKategori();
    } else {
      showToast(res.data.message, 'danger');
    }
  } catch (e) {
    showToast('Gagal menghapus data', 'danger');
  }
};

const showToast = (msg, color) => {
  toast.value = { show: true, msg, color };
};

onMounted(() => {
  loadKategori();
});
</script>