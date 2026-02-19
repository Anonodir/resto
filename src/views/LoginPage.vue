<template>
  <IonPage>
    <IonContent class="ion-padding login-bg">
      <div class="login-card">
        <h2>🍽️ Login Resto</h2>

        <IonInput
          label="Username"
          labelPlacement="floating"
          fill="outline"
          v-model="username"
        />

        <IonInput
          label="Password"
          labelPlacement="floating"
          fill="outline"
          type="password"
          v-model="password"
          class="ion-margin-top"
        />

        <IonButton
          expand="block"
          class="ion-margin-top"
          @click="login"
        >
          Login
        </IonButton>

        <IonToast
          :is-open="toast"
          :message="toastMsg"
          duration="2000"
          color="danger"
          @didDismiss="toast=false"
        />
      </div>
    </IonContent>
  </IonPage>
</template>

<script setup>
import { ref } from 'vue'
import { useRouter } from 'vue-router'
import axios from 'axios'
import {
  IonPage, IonContent, IonInput,
  IonButton, IonToast
} from '@ionic/vue'

const username = ref('')
const password = ref('')
const toast = ref(false)
const toastMsg = ref('')
const router = useRouter()

const login = async () => {
  if (!username.value || !password.value) {
    toastMsg.value = 'Username & password wajib diisi'
    toast.value = true
    return
  }

  try {
    const res = await axios.post(
      'http://localhost/api-resto/login.php',
      {
        username: username.value,
        password: password.value
      }
    )

    if (res.data.status === 'success') {
      localStorage.setItem('user', JSON.stringify(res.data.user))
      router.replace('/dashboard')
    } else {
      toastMsg.value = res.data.message
      toast.value = true
    }
  } catch (err) {
    toastMsg.value = 'Gagal koneksi ke server'
    toast.value = true
  }
}
</script>

<style scoped>
.login-bg {
  --background: linear-gradient(135deg, #ffb347, #ffcc33);
}

.login-card {
  max-width: 360px;
  margin: auto;
  margin-top: 30%;
  background: rgb(0, 0, 0);
  padding: 25px;
  border-radius: 14px;
  text-align: center;
}
</style>
