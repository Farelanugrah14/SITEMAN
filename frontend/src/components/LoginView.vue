<script setup lang="ts">
import { ref } from 'vue'

const emit = defineEmits<{ authenticated: [] }>()
const username = ref('')
const password = ref('')
const showPassword = ref(false)
const submitting = ref(false)
const errorMessage = ref('')

function readCookie(name: string) {
  const cookie = document.cookie.split('; ').find((item) => item.startsWith(`${name}=`))
  return cookie ? decodeURIComponent(cookie.slice(name.length + 1)) : ''
}

async function signIn() {
  errorMessage.value = ''
  submitting.value = true

  try {
    const csrfResponse = await fetch('/sanctum/csrf-cookie', { credentials: 'include' })
    if (!csrfResponse.ok) throw new Error('Tidak dapat memulai sesi. Pastikan server Laravel berjalan.')

    const response = await fetch('/login', {
      method: 'POST',
      credentials: 'include',
      headers: {
        Accept: 'application/json',
        'Content-Type': 'application/json',
        'X-XSRF-TOKEN': readCookie('XSRF-TOKEN'),
      },
      body: JSON.stringify({ username: username.value, password: password.value }),
    })
    const result = await response.json().catch(() => ({}))

    if (!response.ok) {
      errorMessage.value = result.errors?.username?.[0]
        || result.errors?.password?.[0]
        || result.message
        || 'Username atau kata sandi tidak sesuai.'
      return
    }

    emit('authenticated')
  } catch (error) {
    errorMessage.value = error instanceof Error ? error.message : 'Terjadi kendala saat masuk.'
  } finally {
    submitting.value = false
  }
}
</script>

<template>
  <main class="login-screen">
    <section class="login-card" aria-labelledby="login-title">
      <img class="login-logo" src="/tmj-logo.png" alt="Logo resmi Teknik Multimedia dan Jaringan">
      <h1 id="login-title">SI TEMAN</h1>
      <p class="login-subtitle">Sistem Informasi Teknik Multimedia dan Jaringan<br>Politeknik Negeri Ujung Pandang</p>

      <form class="login-form" @submit.prevent="signIn">
        <label class="login-field">
          <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 12a4 4 0 1 0 0-8 4 4 0 0 0 0 8Zm7 8a7 7 0 0 0-14 0h14Z"/></svg>
          <input v-model="username" autocomplete="username" name="username" placeholder="Username" required>
        </label>
        <label class="login-field">
          <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 10V7a6 6 0 0 1 12 0v3h1.5v11h-15V10H6Zm2.5 0h7V7a3.5 3.5 0 0 0-7 0v3Z"/></svg>
          <input v-model="password" :type="showPassword ? 'text' : 'password'" autocomplete="current-password" name="password" placeholder="Password" required>
          <button class="password-toggle" type="button" :aria-label="showPassword ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi'" @click="showPassword = !showPassword">
            <svg v-if="!showPassword" viewBox="0 0 24 24" aria-hidden="true"><path d="M3 3 21 21M10.6 10.7a2 2 0 0 0 2.7 2.7M9.9 5.2A10.8 10.8 0 0 1 12 5c5.7 0 9 7 9 7a16 16 0 0 1-3.1 3.8M6.2 6.3C3.9 8 3 12 3 12s3.3 7 9 7c1.1 0 2.1-.3 3-.7"/></svg>
            <svg v-else viewBox="0 0 24 24" aria-hidden="true"><path d="M3 12s3.3-7 9-7 9 7 9 7-3.3 7-9 7-9-7-9-7Z"/><circle cx="12" cy="12" r="3"/></svg>
          </button>
        </label>
        <p v-if="errorMessage" class="login-error" role="alert">{{ errorMessage }}</p>
        <button class="sign-in-button" type="submit" :disabled="submitting">
          {{ submitting ? 'Memproses…' : 'Sign in' }}
        </button>
      </form>

      <p class="login-copyright">COPYRIGHT © 2026 TMJ.PNUP</p>
    </section>
  </main>
</template>
