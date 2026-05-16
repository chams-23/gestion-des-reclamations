<template>
  <div class="space-y-6 animate-fade-in text-slate-900">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
      <div>
        <h2 class="text-3xl font-extrabold text-slate-900 tracking-tight">Catégories</h2>
        <p class="text-slate-500 font-medium">Gérez les thématiques des réclamations.</p>
      </div>
      <button
        type="button"
        class="btn-primary gap-2"
        @click="openCreate"
      >
        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
          <path fill-rule="evenodd" d="M10 3a1 1 0 011 1v5h5a1 1 0 110 2h-5v5a1 1 0 11-2 0v-5H4a1 1 0 110-2h5V4a1 1 0 011-1z" clip-rule="evenodd" />
        </svg>
        Ajouter une catégorie
      </button>
    </div>

    <!-- Table Card -->
    <div class="card p-0 overflow-hidden">
      <div class="overflow-x-auto">
        <table class="min-w-full text-left text-sm border-separate border-spacing-0">
          <thead class="bg-slate-50/50 text-xs font-bold uppercase tracking-wider text-slate-500">
            <tr>
              <th class="px-6 py-4 border-b border-slate-100">Nom de la catégorie</th>
              <th class="px-6 py-4 border-b border-slate-100">Description</th>
              <th class="px-6 py-4 border-b border-slate-100 text-right">Actions</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-slate-100">
            <tr v-for="row in list" :key="row.id" class="group hover:bg-slate-50/30 transition-colors">
              <td class="px-6 py-4">
                <div class="flex items-center gap-3">
                  <div class="h-8 w-8 rounded-lg bg-indigo-50 flex items-center justify-center text-indigo-600 font-bold text-xs">
                    {{ row.name.charAt(0).toUpperCase() }}
                  </div>
                  <span class="font-bold text-slate-900">{{ row.name }}</span>
                </div>
              </td>
              <td class="px-6 py-4">
                <p class="text-slate-500 line-clamp-1 max-w-md italic">{{ row.description || 'Aucune description' }}</p>
              </td>
              <td class="px-6 py-4 text-right">
                <div class="flex items-center justify-end gap-3 opacity-0 group-hover:opacity-100 transition-opacity">
                  <button 
                    type="button" 
                    class="h-8 w-8 rounded-lg flex items-center justify-center text-slate-400 hover:bg-indigo-50 hover:text-indigo-600 transition-all" 
                    title="Modifier"
                    @click="openEdit(row)"
                  >
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor">
                      <path d="M13.586 3.586a2 2 0 112.828 2.828l-.793.793-2.828-2.828.793-.793zM11.379 5.793L3 14.172V17h2.828l8.38-8.379-2.83-2.828z" />
                    </svg>
                  </button>
                  <button 
                    type="button" 
                    class="h-8 w-8 rounded-lg flex items-center justify-center text-slate-400 hover:bg-red-50 hover:text-red-600 transition-all" 
                    title="Supprimer"
                    @click="remove(row)"
                  >
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor">
                      <path fill-rule="evenodd" d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm5-1a1 1 0 00-1 1v6a1 1 0 102 0V8a1 1 0 00-1-1z" clip-rule="evenodd" />
                    </svg>
                  </button>
                </div>
              </td>
            </tr>
            <tr v-if="list.length === 0">
              <td colspan="3" class="px-6 py-12 text-center text-slate-400 font-medium">
                Aucune catégorie configurée.
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>

    <!-- Modal -->
    <transition name="page">
      <div
        v-if="modal"
        class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 backdrop-blur-sm p-4"
        @click.self="modal = null"
      >
        <form class="w-full max-w-md rounded-2xl bg-white p-8 shadow-2xl animate-slide-up" @submit.prevent="save">
          <div class="flex items-center gap-3 mb-6">
            <div class="h-10 w-10 rounded-xl bg-indigo-600 flex items-center justify-center text-white">
              <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" viewBox="0 0 20 20" fill="currentColor">
                <path d="M7 3a1 1 0 000 2h6a1 1 0 100-2H7zM4 7a1 1 0 011-1h10a1 1 0 110 2H5a1 1 0 01-1-1zM2 11a2 2 0 012-2h12a2 2 0 012 2v4a2 2 0 01-2 2H4a2 2 0 01-2-2v-4z" />
              </svg>
            </div>
            <h3 class="text-xl font-extrabold text-slate-900 tracking-tight">
              {{ modal.id ? 'Modifier la catégorie' : 'Nouvelle catégorie' }}
            </h3>
          </div>

          <div class="space-y-6">
            <div class="space-y-1.5">
              <label class="text-sm font-bold text-slate-700">Nom de la catégorie</label>
              <input v-model="modal.name" required placeholder="Ex: Service Client, Technique..." class="input-field" />
            </div>
            <div class="space-y-1.5">
              <label class="text-sm font-bold text-slate-700">Description (Optionnelle)</label>
              <textarea v-model="modal.description" rows="4" placeholder="Brève description de la catégorie..." class="input-field py-3 resize-none" />
            </div>
          </div>

          <div v-if="modalErr" class="mt-4 rounded-lg bg-red-50 p-3 text-xs font-bold text-red-600 border border-red-100 flex items-center gap-2">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor">
              <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
            </svg>
            {{ modalErr }}
          </div>

          <div class="mt-8 flex justify-end gap-3">
            <button type="button" class="px-4 py-2 text-sm font-bold text-slate-400 hover:text-slate-600 transition-colors uppercase tracking-widest" @click="modal = null">
              Annuler
            </button>
            <button type="submit" class="btn-primary px-8">Enregistrer</button>
          </div>
        </form>
      </div>
    </transition>
  </div>
</template>

<script setup>
import { onMounted, ref } from 'vue'
import api from '../services/api'

const list = ref([])
const modal = ref(null)
const modalErr = ref('')

async function load() {
  const { data } = await api.get('/categories')
  list.value = data.data ?? data
}

function openCreate() {
  modalErr.value = ''
  modal.value = { id: null, name: '', description: '' }
}

function openEdit(row) {
  modalErr.value = ''
  modal.value = { id: row.id, name: row.name, description: row.description || '' }
}

async function remove(row) {
  if (!confirm(`Supprimer la catégorie "${row.name}" ?`)) return
  try {
    await api.delete(`/categories/${row.id}`)
    await load()
  } catch (e) {
    alert(e.response?.data?.message || 'Erreur lors de la suppression.')
  }
}

async function save() {
  modalErr.value = ''
  try {
    if (modal.value.id) {
      await api.put(`/categories/${modal.value.id}`, {
        name: modal.value.name,
        description: modal.value.description || null,
      })
    } else {
      await api.post('/categories', {
        name: modal.value.name,
        description: modal.value.description || null,
      })
    }
    modal.value = null
    await load()
  } catch (e) {
    modalErr.value = e.response?.data?.message || 'Erreur lors de l\'enregistrement.'
  }
}

onMounted(load)
</script>
