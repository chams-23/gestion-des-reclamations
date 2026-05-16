<template>
  <div class="space-y-6 animate-fade-in text-slate-900">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
      <div>
        <h2 class="text-3xl font-extrabold text-slate-900 tracking-tight">Utilisateurs</h2>
        <p class="text-slate-500 font-medium">Gérez les rôles et les accès des membres de la plateforme.</p>
      </div>
      <div class="rounded-lg bg-amber-50 border border-amber-100 px-4 py-2 flex items-center gap-3">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-amber-500" viewBox="0 0 20 20" fill="currentColor">
          <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
        </svg>
        <p class="text-xs font-bold text-amber-700 uppercase tracking-tight">Ne supprimez pas le dernier administrateur</p>
      </div>
    </div>

    <!-- Table Card -->
    <div class="card p-0 overflow-hidden">
      <div class="overflow-x-auto">
        <table class="min-w-full text-left text-sm border-separate border-spacing-0">
          <thead class="bg-slate-50/50 text-xs font-bold uppercase tracking-wider text-slate-500">
            <tr>
              <th class="px-6 py-4 border-b border-slate-100">Utilisateur</th>
              <th class="px-6 py-4 border-b border-slate-100">Rôle</th>
              <th class="px-6 py-4 border-b border-slate-100 text-right">Identifiant</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-slate-100">
            <tr v-for="u in users" :key="u.id" class="group hover:bg-slate-50/30 transition-colors">
              <td class="px-6 py-4">
                <div class="flex items-center gap-3">
                  <div class="h-10 w-10 rounded-full bg-slate-100 flex items-center justify-center text-slate-400 font-bold border border-slate-200 uppercase">
                    {{ u.name.charAt(0) }}
                  </div>
                  <div class="flex flex-col">
                    <span class="font-bold text-slate-900">{{ u.name }}</span>
                    <span class="text-xs text-slate-400 font-medium italic">{{ u.email }}</span>
                  </div>
                </div>
              </td>
              <td class="px-6 py-4">
                <div class="relative max-w-[140px]">
                  <select
                    v-model="u.role"
                    class="input-field h-9 py-1 px-3 appearance-none bg-[url('data:image/svg+xml;charset=utf-8,%3Csvg%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2F20%2Fsvg%22%20fill%3D%22none%22%20viewBox%3D%220%200%2020%2020%22%3E%3Cpath%20stroke%3D%22%236b7280%22%20stroke-linecap%3D%22round%22%20stroke-linejoin%3D%22round%22%20stroke-width%3D%221.5%22%20d%3D%22m6%208%204%204%204-4%22%2F%3E%3C%2Fsvg%3E')] bg-[length:1rem_1rem] bg-[right_0.5rem_center] bg-no-repeat pr-8 text-xs font-bold uppercase tracking-wider transition-all"
                    :class="{
                      'text-indigo-600 border-indigo-100 bg-indigo-50/30': u.role === 'admin',
                      'text-blue-600 border-blue-100 bg-blue-50/30': u.role === 'agent',
                      'text-slate-600 border-slate-200 bg-slate-50/30': u.role === 'client'
                    }"
                    @focus="u._prevRole = u.role"
                    @change="onRoleChange(u)"
                  >
                    <option value="admin">Administrateur</option>
                    <option value="agent">Agent</option>
                    <option value="client">Client</option>
                  </select>
                </div>
              </td>
              <td class="px-6 py-4 text-right">
                <span class="font-mono text-[10px] text-slate-300 uppercase tracking-widest">ID: #{{ u.id }}</span>
              </td>
            </tr>
            <tr v-if="users.length === 0">
              <td colspan="3" class="px-6 py-12 text-center text-slate-400 font-medium italic">
                Aucun utilisateur trouvé.
              </td>
            </tr>
          </tbody>
        </table>
      </div>

      <!-- Pagination -->
      <div v-if="meta && meta.last_page > 1" class="px-6 py-4 bg-slate-50/30 border-t border-slate-100 flex items-center justify-between">
        <span class="text-xs font-bold text-slate-400 uppercase tracking-widest">
          Page {{ meta.current_page }} sur {{ meta.last_page }}
        </span>
        <div class="flex gap-2">
          <button
            type="button"
            class="h-9 px-4 rounded-lg border border-slate-200 bg-white text-xs font-bold text-slate-600 transition-all hover:bg-slate-50 disabled:opacity-40 active:scale-95"
            :disabled="meta.current_page <= 1"
            @click="load(meta.current_page - 1)"
          >
            Précédent
          </button>
          <button
            type="button"
            class="h-9 px-4 rounded-lg border border-slate-200 bg-white text-xs font-bold text-slate-600 transition-all hover:bg-slate-50 disabled:opacity-40 active:scale-95"
            :disabled="meta.current_page >= meta.last_page"
            @click="load(meta.current_page + 1)"
          >
            Suivant
          </button>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { onMounted, ref } from 'vue'
import api from '../services/api'

const users = ref([])
const meta = ref(null)

async function load(page = 1) {
  const { data } = await api.get('/users', { params: { page, per_page: 50 } })
  users.value = data.data.map((u) => ({ ...u, _prevRole: u.role }))
  meta.value = data.meta
}

async function onRoleChange(u) {
  const prev = u._prevRole
  try {
    await api.patch(`/users/${u.id}/role`, { role: u.role })
    u._prevRole = u.role
  } catch (e) {
    alert(e.response?.data?.message || 'Erreur lors de la mise à jour du rôle.')
    u.role = prev
  }
}

onMounted(() => load(1))
</script>
