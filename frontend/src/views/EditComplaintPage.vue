<template>
  <div class="mx-auto max-w-2xl space-y-6">
    <div>
      <RouterLink :to="{ name: 'complaints-detail', params: { id } }" class="text-sm text-slate-500 hover:underline">
        ← Back
      </RouterLink>
      <h2 class="mt-2 text-2xl font-semibold text-slate-900">Edit complaint</h2>
    </div>

    <div v-if="loading" class="text-sm text-slate-500">Loading…</div>
    <form
      v-else
      class="space-y-4 rounded-xl border border-slate-200 bg-white p-6 shadow-sm"
      @submit.prevent="submit"
    >
      <div>
        <label class="text-sm font-medium text-slate-700">Title</label>
        <input v-model="form.title" required maxlength="255" class="mt-1 w-full rounded-md border border-slate-300 px-3 py-2 text-sm" />
      </div>
      <div>
        <label class="text-sm font-medium text-slate-700">Category</label>
        <select v-model="form.category_id" required class="mt-1 w-full rounded-md border border-slate-300 px-3 py-2 text-sm">
          <option v-for="cat in categories" :key="cat.id" :value="cat.id">{{ cat.name }}</option>
        </select>
      </div>
      <div>
        <label class="text-sm font-medium text-slate-700">Description</label>
        <textarea v-model="form.description" required rows="6" class="mt-1 w-full rounded-md border border-slate-300 px-3 py-2 text-sm" />
      </div>
      <p v-if="err" class="text-sm text-red-600">{{ err }}</p>
      <button
        type="submit"
        class="rounded-md bg-slate-900 px-4 py-2 text-sm font-medium text-white hover:bg-slate-800 disabled:opacity-60"
        :disabled="saving"
      >
        {{ saving ? 'Saving…' : 'Save changes' }}
      </button>
    </form>
  </div>
</template>

<script setup>
import { onMounted, reactive, ref } from 'vue'
import { useRouter } from 'vue-router'
import api from '../services/api'

const props = defineProps({
  id: { type: [String, Number], required: true },
})

const router = useRouter()
const loading = ref(true)
const saving = ref(false)
const err = ref('')
const categories = ref([])
const form = reactive({
  title: '',
  description: '',
  category_id: '',
})

onMounted(async () => {
  try {
    const [cats, complaint] = await Promise.all([
      api.get('/categories'),
      api.get(`/complaints/${props.id}`),
    ])
    categories.value = cats.data.data ?? cats.data
    const c = complaint.data.data ?? complaint.data
    form.title = c.title
    form.description = c.description
    form.category_id = c.category_id
  } catch (e) {
    err.value = e.response?.data?.message || 'Could not load complaint.'
  } finally {
    loading.value = false
  }
})

async function submit() {
  err.value = ''
  saving.value = true
  try {
    await api.put(`/complaints/${props.id}`, {
      title: form.title,
      description: form.description,
      category_id: Number(form.category_id),
    })
    router.push({ name: 'complaints-detail', params: { id: props.id } })
  } catch (e) {
    err.value = e.response?.data?.message || 'Update failed.'
    if (e.response?.data?.errors) {
      err.value = Object.values(e.response.data.errors).flat().join(' ')
    }
  } finally {
    saving.value = false
  }
}
</script>
