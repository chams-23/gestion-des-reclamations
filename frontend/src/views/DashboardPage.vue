<template>
  <div class="space-y-8 animate-fade-in text-slate-900">
    <div class="flex flex-col gap-2">
      <h2 class="text-3xl font-extrabold text-slate-900 tracking-tight">Tableau de Bord</h2>
      <p class="text-slate-500 font-medium">Vue d'ensemble de vos réclamations et indicateurs clés.</p>
    </div>

    <div v-if="err" class="rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-800 flex items-center gap-3 animate-shake">
      <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-red-500" viewBox="0 0 20 20" fill="currentColor">
        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
      </svg>
      {{ err }}
    </div>

    <!-- Stats Cards -->
    <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
      <div
        v-for="(c, index) in cards"
        :key="c.label"
        class="card group animate-slide-up"
        :style="{ animationDelay: (index * 100) + 'ms' }"
      >
        <div class="flex items-center justify-between mb-4">
          <div class="h-10 w-10 rounded-lg bg-indigo-50 flex items-center justify-center text-indigo-600 transition-colors group-hover:bg-indigo-600 group-hover:text-white">
            <component :is="c.icon" class="h-6 w-6" />
          </div>
        </div>
        <div class="text-sm font-bold uppercase tracking-wider text-slate-400">{{ c.label }}</div>
        <div class="mt-1 text-3xl font-black text-slate-900">{{ c.value }}</div>
      </div>
    </div>

    <!-- Charts Section -->
    <div class="grid gap-8 lg:grid-cols-2">
      <div v-if="byStatus.length" class="card animate-slide-up" style="animation-delay: 400ms">
        <div class="flex items-center justify-between mb-6 border-b border-slate-50 pb-4">
          <h3 class="text-lg font-bold text-slate-800">Par Statut</h3>
          <div class="h-2 w-2 rounded-full bg-indigo-500"></div>
        </div>
        <div class="h-72">
          <Doughnut :data="statusChartData" :options="chartOptions" />
        </div>
      </div>
      <div v-if="byCategory.length" class="card animate-slide-up" style="animation-delay: 500ms">
        <div class="flex items-center justify-between mb-6 border-b border-slate-50 pb-4">
          <h3 class="text-lg font-bold text-slate-800">Par Catégorie</h3>
          <div class="h-2 w-2 rounded-full bg-indigo-500"></div>
        </div>
        <div class="h-72">
          <Bar :data="categoryChartData" :options="barOptions" />
        </div>
      </div>
    </div>

    <!-- Agent Performance (Admin/Agent only) -->
    <div v-if="agentPerf.length" class="card animate-slide-up" style="animation-delay: 600ms">
      <div class="flex items-center justify-between mb-6 border-b border-slate-50 pb-4">
        <h3 class="text-lg font-bold text-slate-800">Performance des Agents (Réclamations résolues)</h3>
        <div class="h-2 w-2 rounded-full bg-indigo-500"></div>
      </div>
      <div class="h-72">
        <Bar :data="agentChartData" :options="barOptions" />
      </div>
    </div>

    <!-- Empty State -->
    <div v-if="!loading && total === 0" class="flex flex-col items-center justify-center py-20 bg-white rounded-2xl border border-dashed border-slate-300 animate-fade-in">
      <div class="h-20 w-20 rounded-full bg-slate-50 flex items-center justify-center text-slate-300 mb-6">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
        </svg>
      </div>
      <p class="text-lg font-bold text-slate-800">Aucune réclamation trouvée</p>
      <p class="text-slate-500 mt-2 text-center">
        <span v-if="auth.hasRole('client')"> 
          Commencez par créer votre première réclamation dans l'onglet dédié.
        </span>
        <span v-else>Il n'y a pas encore de données à afficher pour votre périmètre.</span>
      </p>
    </div>
  </div>
</template>

<script setup>
import { computed, onMounted, ref, h } from 'vue'
import { Bar, Doughnut } from 'vue-chartjs'
import {
  Chart as ChartJS,
  Title,
  Tooltip,
  Legend,
  ArcElement,
  CategoryScale,
  LinearScale,
  BarElement,
} from 'chart.js'
import api from '../services/api'
import { useAuthStore } from '../stores/auth'

ChartJS.register(Title, Tooltip, Legend, ArcElement, CategoryScale, LinearScale, BarElement)

const auth = useAuthStore()
const err = ref('')
const loading = ref(true)
const total = ref(0)
const byStatus = ref([])
const byCategory = ref([])
const agentPerf = ref([])

// Icons for cards
const IconTotal = h('svg', { xmlns: 'http://www.w3.org/2000/svg', viewBox: '0 0 20 20', fill: 'currentColor' }, [
  h('path', { d: 'M7 3a1 1 0 000 2h6a1 1 0 100-2H7zM4 7a1 1 0 011-1h10a1 1 0 110 2H5a1 1 0 01-1-1zM2 11a2 2 0 012-2h12a2 2 0 012 2v4a2 2 0 01-2 2H4a2 2 0 01-2-2v-4z' })
])
const IconPending = h('svg', { xmlns: 'http://www.w3.org/2000/svg', viewBox: '0 0 20 20', fill: 'currentColor' }, [
  h('path', { 'fill-rule': 'evenodd', d: 'M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z', 'clip-rule': 'evenodd' })
])
const IconProgress = h('svg', { xmlns: 'http://www.w3.org/2000/svg', viewBox: '0 0 20 20', fill: 'currentColor' }, [
  h('path', { 'fill-rule': 'evenodd', d: 'M4 2a1 1 0 011 1v2.101a7.002 7.002 0 0111.601 2.566 1 1 0 11-1.885.666A5.002 5.002 0 005.999 7H9a1 1 0 010 2H4a1 1 0 01-1-1V3a1 1 0 011-1zm.008 9.057a1 1 0 011.276.61A5.002 5.002 0 0014.001 13H11a1 1 0 110-2h5a1 1 0 011 1v5a1 1 0 11-2 0v-2.101a7.002 7.002 0 01-11.601-2.566 1 1 0 01.61-1.276z', 'clip-rule': 'evenodd' })
])
const IconResolved = h('svg', { xmlns: 'http://www.w3.org/2000/svg', viewBox: '0 0 20 20', fill: 'currentColor' }, [
  h('path', { 'fill-rule': 'evenodd', d: 'M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z', 'clip-rule': 'evenodd' })
])

const cards = computed(() => {
  const pending = byStatus.value.find((x) => x.status === 'pending')?.count ?? 0
  const progress = byStatus.value.find((x) => x.status === 'in_progress')?.count ?? 0
  const resolved = byStatus.value.find((x) => x.status === 'resolved')?.count ?? 0
  return [
    { label: 'Total', value: total.value, icon: IconTotal },
    { label: 'En attente', value: pending, icon: IconPending },
    { label: 'En cours', value: progress, icon: IconProgress },
    { label: 'Résolues', value: resolved, icon: IconResolved },
  ]
})

const chartOptions = { 
  responsive: true, 
  maintainAspectRatio: false, 
  plugins: { 
    legend: { 
      position: 'bottom',
      labels: {
        usePointStyle: true,
        padding: 20,
        font: { size: 12, weight: 'bold' }
      }
    } 
  } 
}

const barOptions = {
  responsive: true,
  maintainAspectRatio: false,
  plugins: { legend: { display: false } },
  scales: { 
    x: { grid: { display: false }, ticks: { font: { weight: 'bold' } } },
    y: { grid: { borderDash: [4, 4] }, beginAtZero: true }
  },
}

const statusMap = {
  pending: { label: 'En attente', color: '#f59e0b' },
  in_progress: { label: 'En cours', color: '#3b82f6' },
  resolved: { label: 'Résolue', color: '#10b981' },
  rejected: { label: 'Rejetée', color: '#ef4444' }
}

const statusChartData = computed(() => ({
  labels: byStatus.value.map((x) => statusMap[x.status]?.label || x.status),
  datasets: [
    {
      data: byStatus.value.map((x) => x.count),
      backgroundColor: byStatus.value.map((x) => statusMap[x.status]?.color || '#cbd5e1'),
      borderWidth: 0,
      hoverOffset: 10
    },
  ],
}))

const categoryChartData = computed(() => ({
  labels: byCategory.value.map((x) => x.category_name),
  datasets: [
    {
      data: byCategory.value.map((x) => x.count),
      backgroundColor: '#6366f1',
      borderRadius: 8,
      barThickness: 32
    },
  ],
}))

const agentChartData = computed(() => ({
  labels: agentPerf.value.map((x) => x.agent_name),
  datasets: [
    {
      data: agentPerf.value.map((x) => x.resolved_count),
      backgroundColor: '#10b981',
      borderRadius: 8,
      barThickness: 32
    },
  ],
}))

onMounted(async () => {
  err.value = ''
  loading.value = true
  try {
    const { data } = await api.get('/dashboard/summary')
    total.value = data.total ?? 0
    byStatus.value = data.by_status ?? []
    byCategory.value = data.by_category ?? []
    agentPerf.value = data.agent_performance ?? []
  } catch (e) {
    err.value = e.response?.data?.message || 'Impossible de charger les données.'
  } finally {
    loading.value = false
  }
})
</script>
