<template>
  <div class="flex min-h-screen bg-slate-50 text-slate-900 font-sans selection:bg-indigo-100 selection:text-indigo-700">
    <Sidebar />
    <div class="flex min-w-0 flex-1 flex-col">
      <header class="flex h-16 items-center justify-between border-b border-slate-200 bg-white px-8 sticky top-0 z-10 shadow-sm shadow-slate-100/50">
        <div class="flex items-center gap-4">
          <h1 class="text-lg font-bold text-slate-800 tracking-tight">Gestion du Système</h1>
        </div>
        <div class="flex items-center gap-6 text-sm">
          <div class="flex items-center gap-3 pr-6 border-r border-slate-100">
            <div class="h-9 w-9 rounded-full bg-slate-100 flex items-center justify-center text-slate-600 font-bold border border-slate-200 uppercase">
              {{ auth.user?.name?.charAt(0) || 'U' }}
            </div>
            <div class="flex flex-col">
              <span class="font-semibold text-slate-700 leading-tight">{{ auth.user?.name }}</span>
              <span class="text-[10px] uppercase tracking-wider font-bold text-slate-400 leading-tight">
                {{ auth.user?.role }}
              </span>
            </div>
          </div>
          <button
            type="button"
            class="flex items-center gap-2 rounded-xl px-4 py-2 text-slate-600 hover:bg-red-50 hover:text-red-600 transition-all duration-200 active:scale-95 group font-medium"
            @click="onLogout"
          >
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 transition-transform group-hover:translate-x-0.5" viewBox="0 0 20 20" fill="currentColor">
              <path fill-rule="evenodd" d="M3 3a1 1 0 00-1 1v12a1 1 0 102 0V4a1 1 0 00-1-1zm10.293 9.293a1 1 0 001.414 1.414l3-3a1 1 0 000-1.414l-3-3a1 1 0 10-1.414 1.414L14.586 9H7a1 1 0 100 2h7.586l-1.293 1.293z" clip-rule="evenodd" />
            </svg>
            Déconnexion
          </button>
        </div>
      </header>

      <main class="min-w-0 flex-1 p-8">
        <transition name="page" mode="out-in">
          <div :key="$route.path" class="w-full">
            <router-view />
          </div>
        </transition>
      </main>
      <Chatbot />
    </div>
  </div>
</template>


<script setup>
import { useRouter } from 'vue-router'
import { useAuthStore } from '../../stores/auth'
import Sidebar from './Sidebar.vue'
import Chatbot from '../Chatbot.vue'

const auth = useAuthStore()
const router = useRouter()

async function onLogout() {
  await auth.logout()
  router.push({ name: 'login' })
}
</script>
