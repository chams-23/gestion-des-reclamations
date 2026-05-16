<template>
  <div v-if="loading" class="text-sm text-slate-500">Loading…</div>
  <div v-else-if="error" class="rounded-md border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
    {{ error }}
  </div>
  <div v-else-if="c" class="space-y-6">
    <div class="flex flex-wrap items-start justify-between gap-3">
      <div>
        <RouterLink :to="{ name: 'complaints' }" class="text-sm text-slate-500 hover:underline">← Back</RouterLink>
        <h2 class="mt-2 text-2xl font-semibold text-slate-900">{{ c.title }}</h2>
        <p class="mt-1 text-sm capitalize text-slate-600">Status: {{ c.status.replace('_', ' ') }}</p>
      </div>
      <div class="flex flex-wrap gap-2">
        <RouterLink
          v-if="canEdit"
          :to="{ name: 'complaints-edit', params: { id: c.id } }"
          class="rounded-md border border-slate-300 px-3 py-2 text-sm font-medium text-slate-800 hover:bg-slate-50"
        >
          Edit
        </RouterLink>
        <button
          v-if="auth.hasRole('admin')"
          type="button"
          class="rounded-md border border-red-200 px-3 py-2 text-sm font-medium text-red-700 hover:bg-red-50"
          @click="remove"
        >
          Delete
        </button>
      </div>
    </div>

    <div class="grid gap-6 lg:grid-cols-3">
      <div class="space-y-4 lg:col-span-2">
        <section class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm">
          <h3 class="text-sm font-semibold text-slate-800">Description</h3>
          <p class="mt-2 whitespace-pre-wrap text-sm text-slate-700">{{ c.description }}</p>
        </section>

        <section class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm">
          <h3 class="text-sm font-semibold text-slate-800">Comments</h3>
          <ul class="mt-3 space-y-3">
            <li v-for="cm in c.comments || []" :key="cm.id" class="rounded-md border border-slate-100 bg-slate-50 p-3 text-sm">
              <div class="flex justify-between text-xs text-slate-500">
                <span>{{ cm.user?.name ?? 'User' }}</span>
                <span>{{ formatDate(cm.created_at) }}</span>
              </div>
              <p class="mt-2 text-slate-800">{{ cm.content }}</p>
            </li>
            <li v-if="!c.comments?.length" class="text-sm text-slate-500">No comments yet.</li>
          </ul>

          <form v-if="auth.hasRole('admin', 'agent')" class="mt-4 space-y-2" @submit.prevent="addComment">
            <label class="text-xs font-medium text-slate-600">Add comment</label>
            <textarea
              v-model="commentBody"
              required
              rows="3"
              class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm"
            />
            <button
              type="submit"
              class="rounded-md bg-slate-900 px-4 py-2 text-sm font-medium text-white hover:bg-slate-800"
            >
              Post
            </button>
          </form>
        </section>

        <section class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm">
          <h3 class="text-sm font-semibold text-slate-800">Status history</h3>
          <ul class="mt-3 space-y-2 text-sm text-slate-700">
            <li v-for="h in c.action_histories || []" :key="h.id" class="flex flex-wrap gap-2 border-b border-slate-100 py-2">
              <span class="font-medium capitalize">{{ h.action.replace('_', ' ') }}</span>
              <span v-if="h.old_status || h.new_status" class="text-slate-500">
                {{ h.old_status || '—' }} → {{ h.new_status || '—' }}
              </span>
              <span class="text-xs text-slate-400">{{ h.user?.name }} · {{ formatDate(h.created_at) }}</span>
            </li>
            <li v-if="!c.action_histories?.length" class="text-slate-500">No history.</li>
          </ul>
        </section>
      </div>

      <div class="space-y-4">
        <section class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm text-sm">
          <h3 class="font-semibold text-slate-800">Details</h3>
          <dl class="mt-3 space-y-2 text-slate-600">
            <div class="flex justify-between gap-2">
              <dt>Category</dt>
              <dd class="font-medium text-slate-900">{{ c.category?.name }}</dd>
            </div>
            <div class="flex justify-between gap-2">
              <dt>Client</dt>
              <dd class="text-right text-slate-900">{{ c.client?.name }}</dd>
            </div>
            <div class="flex justify-between gap-2">
              <dt>Agent</dt>
              <dd class="text-right text-slate-900">{{ c.agent?.name ?? 'Unassigned' }}</dd>
            </div>
            <div class="flex justify-between gap-2">
              <dt>Created</dt>
              <dd>{{ formatDate(c.created_at) }}</dd>
            </div>
          </dl>
        </section>

        <section v-if="auth.hasRole('admin')" class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm">
          <h3 class="text-sm font-semibold text-slate-800">Assign agent</h3>
          <form class="mt-3 space-y-2" @submit.prevent="assign">
            <select v-model="assignAgentId" class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm" required>
              <option disabled value="">Select agent</option>
              <option v-for="a in agents" :key="a.id" :value="a.id">{{ a.name }}</option>
            </select>
            <button type="submit" class="w-full rounded-md bg-slate-900 py-2 text-sm font-medium text-white">
              Assign
            </button>
          </form>
        </section>

        <section v-if="auth.hasRole('admin', 'agent')" class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm">
          <h3 class="text-sm font-semibold text-slate-800">Change status</h3>
          <form class="mt-3 space-y-2" @submit.prevent="changeStatus">
            <select v-model="statusForm" class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm" required>
              <option value="pending">Pending</option>
              <option value="in_progress">In progress</option>
              <option value="resolved">Resolved</option>
              <option value="rejected">Rejected</option>
            </select>
            <button type="submit" class="w-full rounded-md bg-slate-900 py-2 text-sm font-medium text-white">
              Update status
            </button>
          </form>
        </section>
      </div>
    </div>
  </div>
</template>

<script setup>
import { computed, onMounted, ref, watch } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import api from '../services/api'
import { useAuthStore } from '../stores/auth'

const props = defineProps({
  id: { type: [String, Number], required: true },
})

const auth = useAuthStore()
const route = useRoute()
const router = useRouter()

const c = ref(null)
const loading = ref(true)
const error = ref('')
const commentBody = ref('')
const assignAgentId = ref('')
const statusForm = ref('pending')
const agents = ref([])

const canEdit = computed(() => {
  if (!c.value) return false
  if (auth.hasRole('admin')) return true
  if (auth.hasRole('agent') && c.value.agent_id === auth.user?.id) return true
  if (auth.hasRole('client') && c.value.user_id === auth.user?.id && c.value.status === 'pending') return true
  return false
})

function formatDate(iso) {
  if (!iso) return '—'
  return new Date(iso).toLocaleString()
}

async function load() {
  loading.value = true
  error.value = ''
  try {
    const { data } = await api.get(`/complaints/${props.id}`)
    c.value = data.data ?? data
    statusForm.value = c.value.status
    if (auth.hasRole('admin')) {
      const u = await api.get('/users')
      const list = u.data.data ?? u.data
      agents.value = list.filter((x) => x.role === 'agent')
    }
  } catch (e) {
    error.value = e.response?.data?.message || 'Could not load complaint.'
    c.value = null
  } finally {
    loading.value = false
  }
}

async function addComment() {
  await api.post(`/complaints/${props.id}/comments`, { content: commentBody.value })
  commentBody.value = ''
  await load()
}

async function assign() {
  await api.put(`/complaints/${props.id}/assign`, { agent_id: Number(assignAgentId.value) })
  assignAgentId.value = ''
  await load()
}

async function changeStatus() {
  await api.put(`/complaints/${props.id}/status`, { status: statusForm.value })
  await load()
}

async function remove() {
  if (!confirm('Delete this complaint permanently?')) return
  await api.delete(`/complaints/${props.id}`)
  router.push({ name: 'complaints' })
}

watch(
  () => route.params.id,
  () => load(),
)

onMounted(load)
</script>
