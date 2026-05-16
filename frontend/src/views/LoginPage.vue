<template>
  <div class="flex min-h-screen bg-slate-50 selection:bg-indigo-100">
    <!-- Left side: Form -->
    <div class="flex flex-1 flex-col justify-center px-6 py-12 lg:px-24 bg-white shadow-2xl z-10 animate-fade-in">
      <div class="sm:mx-auto sm:w-full sm:max-w-md">
        <div class="flex justify-center mb-8">
          <div class="h-12 w-12 rounded-xl bg-indigo-600 flex items-center justify-center shadow-lg shadow-indigo-200">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7 text-white" viewBox="0 0 20 20" fill="currentColor">
              <path d="M10.894 2.553a1 1 0 00-1.788 0l-7 14a1 1 0 001.169 1.409l5-1.429A1 1 0 009 15.571V11a1 1 0 112 0v4.571a1 1 0 00.725.962l5 1.428a1 1 0 001.17-1.408l-7-14z" />
            </svg>
          </div>
        </div>
        <h2 class="text-center text-3xl font-extrabold tracking-tight text-slate-900 animate-slide-up" style="animation-delay: 100ms">
          Bon retour parmi nous
        </h2>
        <p class="mt-2 text-center text-sm text-slate-500 animate-slide-up" style="animation-delay: 200ms">
          Veuillez vous connecter à votre compte
        </p>
      </div>

      <div class="mt-10 sm:mx-auto sm:w-full sm:max-w-md animate-slide-up" style="animation-delay: 300ms">
        <form class="space-y-6" @submit.prevent="submit">
          <div>
            <label for="email" class="block text-sm font-semibold text-slate-700">Adresse e-mail</label>
            <div class="mt-1">
              <input
                id="email"
                v-model="email"
                type="email"
                required
                autocomplete="username"
                class="input-field"
                placeholder="nom@entreprise.com"
              />
            </div>
          </div>

          <div>
            <label for="password" class="block text-sm font-semibold text-slate-700">Mot de passe</label>
            <div class="mt-1">
              <input
                id="password"
                v-model="password"
                type="password"
                required
                autocomplete="current-password"
                class="input-field"
                placeholder="••••••••"
              />
            </div>
          </div>


          <div v-if="error" class="rounded-lg bg-red-50 p-4 border border-red-100 animate-shake">
            <div class="flex">
              <div class="flex-shrink-0">
                <svg class="h-5 w-5 text-red-400" viewBox="0 0 20 20" fill="currentColor">
                  <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
                </svg>
              </div>
              <div class="ml-3 text-sm font-medium text-red-700">{{ error }}</div>
            </div>
          </div>

          <button
            type="submit"
            class="btn-primary w-full h-11"
            :disabled="loading"
          >
            <span v-if="loading" class="flex items-center gap-2">
              <svg class="animate-spin h-4 w-4 text-white" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" fill="none"></circle>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
              </svg>
              Connexion en cours...
            </span>
            <span v-else>Se connecter</span>
          </button>
        </form>

        <div class="mt-8 pt-8 border-t border-slate-100">
          <h3 class="text-xs font-bold text-slate-400 uppercase tracking-widest mb-4">Accès Rapide Démo</h3>
          <div class="grid grid-cols-1 gap-2">
            <button @click="email='admin@example.com';password='password'" class="text-left px-3 py-2 rounded-lg text-xs font-medium text-slate-600 bg-slate-50 hover:bg-indigo-50 hover:text-indigo-600 transition-colors">Admin : admin@example.com</button>
            <button @click="email='agent1@example.com';password='password'" class="text-left px-3 py-2 rounded-lg text-xs font-medium text-slate-600 bg-slate-50 hover:bg-indigo-50 hover:text-indigo-600 transition-colors">Agent : agent1@example.com</button>
            <button @click="email='client1@example.com';password='password'" class="text-left px-3 py-2 rounded-lg text-xs font-medium text-slate-600 bg-slate-50 hover:bg-indigo-50 hover:text-indigo-600 transition-colors">Client : client1@example.com</button>
          </div>
        </div>
      </div>
    </div>

    <!-- Right side: Visual -->
    <div class="hidden lg:flex flex-1 bg-indigo-600 relative overflow-hidden">
      <div class="absolute inset-0 bg-gradient-to-br from-indigo-600 to-indigo-900 opacity-90"></div>
      <div class="absolute inset-0" style="background-image: url('https://www.transparenttextures.com/patterns/cubes.png'); opacity: 0.1;"></div>
      
      <div class="relative z-10 flex flex-col items-center justify-center w-full p-12 text-white text-center animate-fade-in" style="animation-delay: 400ms">
        <div class="max-w-md">
          <h2 class="text-4xl font-bold mb-6">Simplifiez vos réclamations</h2>
          <p class="text-indigo-100 text-lg leading-relaxed">
            Notre portail offre une plateforme professionnelle pour gérer et résoudre les problèmes efficacement, garantissant le plus haut niveau de satisfaction à vos clients.
          </p>

          <div class="mt-12 flex justify-center gap-4">
            <div class="h-1 w-12 rounded-full bg-white opacity-20"></div>
            <div class="h-1 w-12 rounded-full bg-white"></div>
            <div class="h-1 w-12 rounded-full bg-white opacity-20"></div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>


<script setup>
import { ref } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import { useAuthStore } from '../stores/auth'

const email = ref('')
const password = ref('')
const loading = ref(false)
const error = ref('')

const auth = useAuthStore()
const router = useRouter()
const route = useRoute()

async function submit() {
  error.value = ''
  loading.value = true
  try {
    await auth.login(email.value, password.value)
    const redirect = route.query.redirect || '/dashboard'
    router.push(typeof redirect === 'string' ? redirect : '/dashboard')
  } catch (e) {
    error.value = e.response?.data?.message || 'Login failed.'
  } finally {
    loading.value = false
  }
}
</script>
