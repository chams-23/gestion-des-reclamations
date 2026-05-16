<template>
  <div class="space-y-6">
    <div class="flex flex-wrap items-end justify-between gap-3">
      <div>
        <h2 class="text-2xl font-semibold text-slate-900">Reports</h2>
        <p class="text-sm text-slate-500">Analytics for your scope</p>
      </div>
      <div class="flex flex-wrap items-end gap-2">
        <div>
          <label class="text-xs font-medium text-slate-600">From</label>
          <input v-model="from" type="date" class="mt-1 rounded-md border border-slate-300 px-3 py-2 text-sm" />
        </div>
        <div>
          <label class="text-xs font-medium text-slate-600">To</label>
          <input v-model="to" type="date" class="mt-1 rounded-md border border-slate-300 px-3 py-2 text-sm" />
        </div>
        <button
          type="button"
          class="rounded-md bg-slate-900 px-4 py-2 text-sm font-medium text-white hover:bg-slate-800"
          @click="load"
        >
          Refresh
        </button>
        <button
          type="button"
          class="rounded-md border border-slate-300 px-4 py-2 text-sm text-slate-800"
          @click="downloadPdf"
        >
          Export PDF
        </button>
        <button
          type="button"
          class="rounded-md border border-slate-300 px-4 py-2 text-sm text-slate-800"
          @click="downloadExcel"
        >
          Export Excel
        </button>
      </div>
    </div>

    <div v-if="err" class="rounded-md border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">{{ err }}</div>

    <div class="grid gap-6 lg:grid-cols-2">
      <div class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm">
        <h3 class="text-sm font-semibold text-slate-800">Complaints over period</h3>
        <p class="text-xs text-slate-500">Total: {{ periodTotal }}</p>
        <div class="mt-4 h-64">
          <Line v-if="lineData" :data="lineData" :options="lineOptions" />
        </div>
      </div>
      <div class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm">
        <h3 class="text-sm font-semibold text-slate-800">By status</h3>
        <div class="mt-4 h-64">
          <Doughnut v-if="statusData" :data="statusData" :options="doughnutOptions" />
        </div>
      </div>
    </div>

    <div class="grid gap-6 lg:grid-cols-2">
      <div class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm">
        <h3 class="text-sm font-semibold text-slate-800">By category</h3>
        <div class="mt-4 h-64">
          <Bar v-if="categoryData" :data="categoryData" :options="barOptions" />
        </div>
      </div>
      <div class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm">
        <h3 class="text-sm font-semibold text-slate-800">Agent performance (resolved)</h3>
        <div class="mt-4 h-64">
          <Bar v-if="agentData" :data="agentData" :options="barOptions" />
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { computed, onMounted, ref } from 'vue'
import { Line, Bar, Doughnut } from 'vue-chartjs'
import {
  Chart as ChartJS,
  Title,
  Tooltip,
  Legend,
  LineElement,
  PointElement,
  CategoryScale,
  LinearScale,
  BarElement,
  ArcElement,
} from 'chart.js'
import api from '../services/api'

ChartJS.register(
  Title,
  Tooltip,
  Legend,
  LineElement,
  PointElement,
  CategoryScale,
  LinearScale,
  BarElement,
  ArcElement,
)

const err = ref('')
const from = ref('')
const to = ref('')
const periodRows = ref([])
const periodTotal = ref(0)
const byStatus = ref([])
const byCategory = ref([])
const agentPerf = ref([])

const lineOptions = { responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } } }
const doughnutOptions = { responsive: true, maintainAspectRatio: false, plugins: { legend: { position: 'bottom' } } }
const barOptions = {
  responsive: true,
  maintainAspectRatio: false,
  plugins: { legend: { display: false } },
  scales: { x: { ticks: { maxRotation: 45, minRotation: 0 } } },
}

const lineData = computed(() => ({
  labels: periodRows.value.map((r) => r.date),
  datasets: [
    {
      label: 'Complaints',
      borderColor: '#0f172a',
      backgroundColor: 'rgba(15,23,42,0.15)',
      tension: 0.25,
      fill: true,
      data: periodRows.value.map((r) => r.count),
    },
  ],
}))

const statusData = computed(() => ({
  labels: byStatus.value.map((x) => x.status.replace('_', ' ')),
  datasets: [
    {
      backgroundColor: ['#94a3b8', '#3b82f6', '#22c55e', '#ef4444'],
      data: byStatus.value.map((x) => x.count),
    },
  ],
}))

const categoryData = computed(() => ({
  labels: byCategory.value.map((x) => x.category_name),
  datasets: [
    {
      label: 'Count',
      backgroundColor: '#334155',
      data: byCategory.value.map((x) => x.count),
    },
  ],
}))

const agentData = computed(() => ({
  labels: agentPerf.value.map((x) => x.agent_name),
  datasets: [
    {
      label: 'Resolved',
      backgroundColor: '#0f172a',
      data: agentPerf.value.map((x) => x.resolved_count),
    },
  ],
}))

function defaultRange() {
  const end = new Date()
  const start = new Date()
  start.setDate(end.getDate() - 30)
  to.value = end.toISOString().slice(0, 10)
  from.value = start.toISOString().slice(0, 10)
}

async function load() {
  err.value = ''
  try {
    const params = { from: from.value, to: to.value }
    const [p, st, cat, ag] = await Promise.all([
      api.get('/reports/by-period', { params }),
      api.get('/reports/by-status'),
      api.get('/reports/by-category'),
      api.get('/reports/agent-performance'),
    ])
    periodRows.value = p.data.data
    periodTotal.value = p.data.total
    byStatus.value = st.data.data
    byCategory.value = cat.data.data
    agentPerf.value = ag.data.data
  } catch (e) {
    err.value = e.response?.data?.message || 'Could not load reports.'
  }
}

async function downloadPdf() {
  const res = await api.get('/reports/export/pdf', {
    params: { from: from.value, to: to.value },
    responseType: 'blob',
  })
  const url = URL.createObjectURL(res.data)
  const a = document.createElement('a')
  a.href = url
  a.download = `complaints-${from.value}-${to.value}.pdf`
  a.click()
  URL.revokeObjectURL(url)
}

async function downloadExcel() {
  const res = await api.get('/reports/export/excel', {
    params: { from: from.value, to: to.value },
    responseType: 'blob',
  })
  const url = URL.createObjectURL(res.data)
  const a = document.createElement('a')
  a.href = url
  a.download = `complaints-${from.value}-${to.value}.xlsx`
  a.click()
  URL.revokeObjectURL(url)
}

onMounted(() => {
  defaultRange()
  load()
})
</script>
