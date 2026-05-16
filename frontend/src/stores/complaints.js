import { defineStore } from 'pinia'
import { ref } from 'vue'
import api from '../services/api'

export const useComplaintsStore = defineStore('complaints', () => {
  const list = ref([])
  const meta = ref(null)
  const loading = ref(false)
  const filters = ref({
    search: '',
    status: '',
    category_id: '',
    date_from: '',
    date_to: '',
  })

  function buildParams(page = 1) {
    const p = { page }
    const f = filters.value
    if (f.search) p.search = f.search
    if (f.status) p.status = f.status
    if (f.category_id) p.category_id = f.category_id
    if (f.date_from) p.date_from = f.date_from
    if (f.date_to) p.date_to = f.date_to
    return p
  }

  async function fetchList(page = 1) {
    loading.value = true
    try {
      const { data } = await api.get('/complaints', { params: buildParams(page) })
      list.value = data.data
      meta.value = data.meta
    } finally {
      loading.value = false
    }
  }

  async function fetchOne(id) {
    const { data } = await api.get(`/complaints/${id}`)
    return data.data ?? data
  }

  return { list, meta, loading, filters, fetchList, fetchOne }
})
