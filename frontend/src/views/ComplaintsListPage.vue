<template>
  <div class="space-y-6 animate-fade-in text-slate-900">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
      <div>
        <h2 class="text-3xl font-extrabold text-slate-900 tracking-tight">Réclamations</h2>
        <p class="text-slate-500 font-medium">Gérez et suivez l'état de vos demandes.</p>
      </div>
      <RouterLink
        v-if="auth.hasRole('client')"
        :to="{ name: 'complaints-create' }"
        class="btn-primary gap-2"
      >
        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
          <path fill-rule="evenodd" d="M10 3a1 1 0 011 1v5h5a1 1 0 110 2h-5v5a1 1 0 11-2 0v-5H4a1 1 0 110-2h5V4a1 1 0 011-1z" clip-rule="evenodd" />
        </svg>
        Nouvelle réclamation
      </RouterLink>
    </div>

    <!-- Filters Card -->
    <div class="card space-y-6">
      <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-4">
        <div class="space-y-1.5">
          <label class="text-sm font-bold text-slate-700">Recherche</label>
          <div class="relative group">
            <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-slate-400 group-focus-within:text-indigo-500 transition-colors">
              <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor">
                <path fill-rule="evenodd" d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z" clip-rule="evenodd" />
              </svg>
            </span>
            <input
              v-model="store.filters.search"
              class="input-field pl-10"
              placeholder="Titre ou description..."
              @keyup.enter="apply"
            />
          </div>
        </div>

        <div class="space-y-1.5">
          <label class="text-sm font-bold text-slate-700">Statut</label>
          <select v-model="store.filters.status" class="input-field appearance-none bg-[url('data:image/svg+xml;charset=utf-8,%3Csvg%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2F20%2Fsvg%22%20fill%3D%22none%22%20viewBox%3D%220%200%2020%2020%22%3E%3Cpath%20stroke%3D%22%236b7280%22%20stroke-linecap%3D%22round%22%20stroke-linejoin%3D%22round%22%20stroke-width%3D%221.5%22%20d%3D%22m6%208%204%204%204-4%22%2F%3E%3C%2Fsvg%3E')] bg-[length:1.25rem_1.25rem] bg-[right_0.5rem_center] bg-no-repeat pr-10">
            <option value="">Tous les statuts</option>
            <option value="pending">En attente</option>
            <option value="in_progress">En cours</option>
            <option value="resolved">Résolue</option>
            <option value="rejected">Rejetée</option>
          </select>
        </div>

        <div class="space-y-1.5">
          <label class="text-sm font-bold text-slate-700">Catégorie</label>
          <select
            v-model="store.filters.category_id"
            class="input-field appearance-none bg-[url('data:image/svg+xml;charset=utf-8,%3Csvg%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2F20%2Fsvg%22%20fill%3D%22none%22%20viewBox%3D%220%200%2020%2020%22%3E%3Cpath%20stroke%3D%22%236b7280%22%20stroke-linecap%3D%22round%22%20stroke-linejoin%3D%22round%22%20stroke-width%3D%221.5%22%20d%3D%22m6%208%204%204%204-4%22%2F%3E%3C%2Fsvg%3E')] bg-[length:1.25rem_1.25rem] bg-[right_0.5rem_center] bg-no-repeat pr-10"
          >
            <option value="">Toutes les catégories</option>
            <option v-for="c in categories" :key="c.id" :value="c.id">{{ c.name }}</option>
          </select>
        </div>

        <div class="grid grid-cols-2 gap-4">
          <div class="space-y-1.5">
            <label class="text-sm font-bold text-slate-700">Du</label>
            <input v-model="store.filters.date_from" type="date" class="input-field px-2" />
          </div>
          <div class="space-y-1.5">
            <label class="text-sm font-bold text-slate-700">Au</label>
            <input v-model="store.filters.date_to" type="date" class="input-field px-2" />
          </div>
        </div>
      </div>

      <div class="flex items-center justify-end gap-3 pt-2 border-t border-slate-50">
        <button
          type="button"
          class="inline-flex items-center justify-center rounded-lg border border-slate-200 bg-white px-4 py-2 text-sm font-bold text-slate-600 transition-all hover:bg-slate-50 active:scale-95"
          @click="reset"
        >
          Réinitialiser
        </button>
        <button
          type="button"
          class="btn-primary px-8"
          @click="apply"
        >
          Filtrer
        </button>
      </div>
    </div>

    <!-- Table Card -->
    <div class="card p-0 overflow-hidden">
      <div class="overflow-x-auto">
        <table class="min-w-full text-left text-sm border-separate border-spacing-0">
          <thead class="bg-slate-50/50 text-xs font-bold uppercase tracking-wider text-slate-500">
            <tr>
              <th class="px-6 py-4 border-b border-slate-100">Réclamation</th>
              <th class="px-6 py-4 border-b border-slate-100 text-center">Statut</th>
              <th class="px-6 py-4 border-b border-slate-100">Catégorie</th>
              <th class="px-6 py-4 border-b border-slate-100">Date de création</th>
              <th class="px-6 py-4 border-b border-slate-100 text-right">Actions</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-slate-100">
            <tr v-if="store.loading">
              <td colspan="5" class="px-6 py-12 text-center">
                <div class="flex flex-col items-center gap-3">
                  <svg class="animate-spin h-8 w-8 text-indigo-500" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" fill="none"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                  </svg>
                  <span class="font-bold text-slate-400">Chargement des réclamations...</span>
                </div>
              </td>
            </tr>
            <tr v-for="row in store.list" v-else :key="row.id" class="group hover:bg-slate-50/50 transition-colors">
              <td class="px-6 py-4">
                <div class="flex flex-col gap-0.5">
                  <span class="font-bold text-slate-900 group-hover:text-indigo-600 transition-colors">{{ row.title }}</span>
                  <span class="text-[10px] font-mono text-slate-400 uppercase tracking-tighter">ID: #{{ row.id }}</span>
                </div>
              </td>
              <td class="px-6 py-4">
                <div class="flex justify-center">
                  <span :class="[
                    'px-2.5 py-1 rounded-full text-[11px] font-bold uppercase tracking-wider border transition-all',
                    statusStyles[row.status] || 'bg-slate-50 text-slate-500 border-slate-100'
                  ]">
                    {{ statusMap[row.status] || row.status }}
                  </span>
                </div>
              </td>
              <td class="px-6 py-4">
                <span class="inline-flex items-center gap-1.5 px-2 py-1 rounded-lg bg-slate-100 text-slate-600 text-xs font-bold">
                  <span class="h-1.5 w-1.5 rounded-full bg-slate-400"></span>
                  {{ row.category?.name ?? '—' }}
                </span>
              </td>
              <td class="px-6 py-4 text-slate-500 font-medium italic text-xs">
                {{ formatDate(row.created_at) }}
              </td>
              <td class="px-6 py-4 text-right">
                <RouterLink
                  :to="{ name: 'complaints-detail', params: { id: row.id } }"
                  class="inline-flex items-center gap-1.5 font-bold text-indigo-600 hover:text-indigo-700 transition-colors text-xs uppercase tracking-widest"
                >
                  Détails
                  <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd" />
                  </svg>
                </RouterLink>
              </td>
            </tr>
            <tr v-if="!store.loading && store.list.length === 0">
              <td colspan="5" class="px-6 py-20 text-center">
                <div class="flex flex-col items-center gap-2">
                  <div class="h-12 w-12 rounded-full bg-slate-50 flex items-center justify-center text-slate-300">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 9.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                  </div>
                  <span class="text-slate-500 font-bold">Aucune réclamation trouvée pour ces critères.</span>
                </div>
              </td>
            </tr>
          </tbody>
        </table>
      </div>

      <!-- Pagination -->
      <div v-if="store.meta && store.meta.last_page > 1" class="px-6 py-4 bg-slate-50/30 border-t border-slate-100 flex items-center justify-between">
        <span class="text-xs font-bold text-slate-400 uppercase tracking-widest">
          Page {{ store.meta.current_page }} sur {{ store.meta.last_page }}
        </span>
        <div class="flex gap-2">
          <button
            type="button"
            class="h-9 px-4 rounded-lg border border-slate-200 bg-white text-xs font-bold text-slate-600 transition-all hover:bg-slate-50 disabled:opacity-40 active:scale-95"
            :disabled="store.meta.current_page <= 1"
            @click="page(store.meta.current_page - 1)"
          >
            Précédent
          </button>
          <button
            type="button"
            class="h-9 px-4 rounded-lg border border-slate-200 bg-white text-xs font-bold text-slate-600 transition-all hover:bg-slate-50 disabled:opacity-40 active:scale-95"
            :disabled="store.meta.current_page >= store.meta.last_page"
            @click="page(store.meta.current_page + 1)"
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
import { useAuthStore } from '../stores/auth'
import { useComplaintsStore } from '../stores/complaints'

const auth = useAuthStore()
const store = useComplaintsStore()
const categories = ref([])

const statusMap = {
  pending: 'En attente',
  in_progress: 'En cours',
  resolved: 'Résolue',
  rejected: 'Rejetée'
}

const statusStyles = {
  pending: 'bg-amber-50 text-amber-600 border-amber-100',
  in_progress: 'bg-blue-50 text-blue-600 border-blue-100',
  resolved: 'bg-emerald-50 text-emerald-600 border-emerald-100',
  rejected: 'bg-red-50 text-red-600 border-red-100'
}

function formatDate(iso) {
  if (!iso) return '—'
  return new Date(iso).toLocaleDateString('fr-FR', {
    day: '2-digit',
    month: 'short',
    year: 'numeric'
  })
}

async function loadCategories() {
  const { data } = await api.get('/categories')
  categories.value = data.data ?? data
}

function apply() {
  store.fetchList(1)
}

function reset() {
  store.filters.search = ''
  store.filters.status = ''
  store.filters.category_id = ''
  store.filters.date_from = ''
  store.filters.date_to = ''
  store.fetchList(1)
}

function page(n) {
  store.fetchList(n)
}

onMounted(async () => {
  await loadCategories()
  await store.fetchList(1)
})
</script>
