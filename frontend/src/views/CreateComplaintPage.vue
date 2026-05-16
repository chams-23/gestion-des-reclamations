<template>
  <div class="mx-auto max-w-3xl space-y-8 animate-fade-in text-slate-900">
    <!-- Breadcrumb & Title -->
    <div class="flex flex-col gap-3">
      <RouterLink 
        :to="{ name: 'complaints' }" 
        class="inline-flex items-center gap-1.5 text-xs font-bold text-slate-400 hover:text-indigo-600 transition-colors uppercase tracking-widest"
      >
        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor">
          <path fill-rule="evenodd" d="M9.707 16.707a1 1 0 01-1.414 0l-6-6a1 1 0 010-1.414l6-6a1 1 0 011.414 1.414L5.414 9H17a1 1 0 110 2H5.414l4.293 4.293a1 1 0 010 1.414z" clip-rule="evenodd" />
        </svg>
        Retour aux réclamations
      </RouterLink>
      <h2 class="text-3xl font-extrabold text-slate-900 tracking-tight">Nouvelle Réclamation</h2>
      <p class="text-slate-500 font-medium">Décrivez votre problème en détail pour nous aider à le résoudre rapidement.</p>
    </div>

    <!-- Form Card -->
    <form class="card space-y-8" @submit.prevent="submit">
      <div class="grid gap-8">
        <!-- Title -->
        <div class="space-y-2">
          <label class="text-sm font-bold text-slate-700 flex items-center gap-2">
            Titre de la réclamation
            <span class="text-red-500">*</span>
          </label>
          <input 
            v-model="form.title" 
            required 
            maxlength="255" 
            placeholder="Ex: Problème de connexion internet..."
            class="input-field h-12 text-base" 
          />
          <p class="text-xs text-slate-400 italic">Un titre clair aide à traiter votre demande plus vite.</p>
        </div>

        <!-- Category -->
        <div class="space-y-2">
          <label class="text-sm font-bold text-slate-700 flex items-center gap-2">
            Catégorie
            <span class="text-red-500">*</span>
          </label>
          <div class="relative">
            <select 
              v-model="form.category_id" 
              required 
              class="input-field h-12 appearance-none bg-[url('data:image/svg+xml;charset=utf-8,%3Csvg%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2F20%2Fsvg%22%20fill%3D%22none%22%20viewBox%3D%220%200%2020%2020%22%3E%3Cpath%20stroke%3D%22%236b7280%22%20stroke-linecap%3D%22round%22%20stroke-linejoin%3D%22round%22%20stroke-width%3D%221.5%22%20d%3D%22m6%208%204%204%204-4%22%2F%3E%3C%2Fsvg%3E')] bg-[length:1.25rem_1.25rem] bg-[right_1rem_center] bg-no-repeat pr-12"
            >
              <option disabled value="">Veuillez choisir une catégorie</option>
              <option v-for="cat in categories" :key="cat.id" :value="cat.id">{{ cat.name }}</option>
            </select>
          </div>
        </div>

        <!-- Description -->
        <div class="space-y-2">
          <label class="text-sm font-bold text-slate-700 flex items-center gap-2">
            Description détaillée
            <span class="text-red-500">*</span>
          </label>
          <textarea 
            v-model="form.description" 
            required 
            rows="8" 
            placeholder="Décrivez ici votre réclamation avec le plus de détails possible..."
            class="input-field py-4 resize-none" 
          />
          <div class="flex justify-between items-center">
            <span class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Format texte uniquement</span>
            <span :class="['text-[10px] font-bold uppercase tracking-widest', form.description.length > 500 ? 'text-amber-500' : 'text-slate-400']">
              {{ form.description.length }} caractères
            </span>
          </div>
        </div>
      </div>

      <!-- Error Message -->
      <transition name="page">
        <div v-if="err" class="rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-800 flex items-center gap-3">
          <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-red-500" viewBox="0 0 20 20" fill="currentColor">
            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
          </svg>
          {{ err }}
        </div>
      </transition>

      <!-- Actions -->
      <div class="flex items-center justify-end gap-4 pt-4 border-t border-slate-50">
        <RouterLink 
          :to="{ name: 'complaints' }" 
          class="px-6 py-2.5 text-sm font-bold text-slate-400 hover:text-slate-600 transition-all uppercase tracking-widest"
        >
          Annuler
        </RouterLink>
        <button
          type="submit"
          class="btn-primary px-10 h-12 shadow-indigo-100"
          :disabled="saving"
        >
          <span v-if="saving" class="flex items-center gap-2">
            <svg class="animate-spin h-4 w-4 text-white" viewBox="0 0 24 24">
              <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" fill="none"></circle>
              <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
            </svg>
            Envoi en cours...
          </span>
          <span v-else>Envoyer ma réclamation</span>
        </button>
      </div>
    </form>
  </div>
</template>

<script setup>
import { onMounted, reactive, ref } from 'vue'
import { useRouter } from 'vue-router'
import api from '../services/api'

const router = useRouter()
const categories = ref([])
const saving = ref(false)
const err = ref('')
const form = reactive({
  title: '',
  description: '',
  category_id: '',
})

onMounted(async () => {
  const { data } = await api.get('/categories')
  categories.value = data.data ?? data
})

async function submit() {
  err.value = ''
  saving.value = true
  try {
    const payload = {
      title: form.title,
      description: form.description,
      category_id: Number(form.category_id),
    }
    const { data } = await api.post('/complaints', payload)
    const row = data.data ?? data
    router.push({ name: 'complaints-detail', params: { id: row.id } })
  } catch (e) {
    err.value = e.response?.data?.message || 'Impossible de créer la réclamation.'
    if (e.response?.data?.errors) {
      err.value = Object.values(e.response.data.errors).flat().join(' ')
    }
  } finally {
    saving.value = false
  }
}
</script>
