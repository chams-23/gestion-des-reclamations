<template>
  <aside class="w-64 shrink-0 border-r border-slate-200 bg-white text-slate-900 transition-all duration-300">
    <div class="flex h-16 items-center px-6 border-b border-slate-100 mb-4">
      <div class="flex items-center gap-2">
        <div class="h-8 w-8 rounded-lg bg-indigo-600 flex items-center justify-center">
          <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-white" viewBox="0 0 20 20" fill="currentColor">
            <path d="M10.894 2.553a1 1 0 00-1.788 0l-7 14a1 1 0 001.169 1.409l5-1.429A1 1 0 009 15.571V11a1 1 0 112 0v4.571a1 1 0 00.725.962l5 1.428a1 1 0 001.17-1.408l-7-14z" />
          </svg>
        </div>
        <span class="text-xl font-bold tracking-tight text-slate-900">Portail</span>
      </div>
    </div>
    
    <nav class="flex flex-col gap-1 px-3 pb-6">
      <RouterLink
        v-for="item in links"
        :key="item.to"
        :to="item.to"
        class="group flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium text-slate-600 transition-all duration-200 hover:bg-slate-50 hover:text-indigo-600"
        active-class="bg-indigo-50 !text-indigo-600 shadow-sm shadow-indigo-100"
      >
        <component :is="item.icon" class="h-5 w-5 transition-transform duration-200 group-hover:scale-110" />
        {{ item.label }}
      </RouterLink>
    </nav>
  </aside>
</template>

<script setup>
import { computed, h } from 'vue'
import { useAuthStore } from '../../stores/auth'

const auth = useAuthStore()

// Inline SVG icons as components
const IconDashboard = h('svg', { xmlns: 'http://www.w3.org/2000/svg', viewBox: '0 0 20 20', fill: 'currentColor' }, [
  h('path', { d: 'M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z' })
])

const IconComplaints = h('svg', { xmlns: 'http://www.w3.org/2000/svg', viewBox: '0 0 20 20', fill: 'currentColor' }, [
  h('path', { 'fill-rule': 'evenodd', d: 'M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z', 'clip-rule': 'evenodd' })
])

const IconCreate = h('svg', { xmlns: 'http://www.w3.org/2000/svg', viewBox: '0 0 20 20', fill: 'currentColor' }, [
  h('path', { 'fill-rule': 'evenodd', d: 'M10 3a1 1 0 011 1v5h5a1 1 0 110 2h-5v5a1 1 0 11-2 0v-5H4a1 1 0 110-2h5V4a1 1 0 011-1z', 'clip-rule': 'evenodd' })
])

const IconReports = h('svg', { xmlns: 'http://www.w3.org/2000/svg', viewBox: '0 0 20 20', fill: 'currentColor' }, [
  h('path', { d: 'M2 11a1 1 0 011-1h2a1 1 0 011 1v5a1 1 0 01-1 1H3a1 1 0 01-1-1v-5zM8 7a1 1 0 011-1h2a1 1 0 011 1v9a1 1 0 01-1 1H9a1 1 0 01-1-1V7zM14 4a1 1 0 011-1h2a1 1 0 011 1v12a1 1 0 01-1 1h-2a1 1 0 01-1-1V4z' })
])

const IconCategories = h('svg', { xmlns: 'http://www.w3.org/2000/svg', viewBox: '0 0 20 20', fill: 'currentColor' }, [
  h('path', { 'fill-rule': 'evenodd', d: 'M17.707 9.293a1 1 0 010 1.414l-7 7a1 1 0 01-1.414 0l-7-7A1 1 0 013.707 8.586L10 14.879l6.293-6.293a1 1 0 011.414 0z', 'clip-rule': 'evenodd' }),
  h('path', { 'fill-rule': 'evenodd', d: 'M17.707 3.293a1 1 0 010 1.414l-7 7a1 1 0 01-1.414 0l-7-7A1 1 0 013.707 2.586L10 8.879l6.293-6.293a1 1 0 011.414 0z', 'clip-rule': 'evenodd' })
])

const IconUsers = h('svg', { xmlns: 'http://www.w3.org/2000/svg', viewBox: '0 0 20 20', fill: 'currentColor' }, [
  h('path', { d: 'M9 6a3 3 0 11-6 0 3 3 0 016 0zM17 6a3 3 0 11-6 0 3 3 0 016 0zM12.93 17c.046-.327.07-.66.07-1a6.97 6.97 0 00-1.5-4.33A5 5 0 0119 16v1h-6.07zM6 11a5 5 0 015 5v1H1v-1a5 5 0 015-5z' })
])

const links = computed(() => {
  const all = [
    { to: { name: 'dashboard' }, label: 'Tableau de bord', icon: IconDashboard, show: true },
    { to: { name: 'complaints' }, label: 'Réclamations', icon: IconComplaints, show: true },
    { to: { name: 'complaints-create' }, label: 'Nouvelle réclamation', icon: IconCreate, show: auth.hasRole('client') },
    { to: { name: 'reports' }, label: 'Rapports', icon: IconReports, show: auth.hasRole('admin', 'agent') },
    { to: { name: 'categories' }, label: 'Catégories', icon: IconCategories, show: auth.hasRole('admin') },
    { to: { name: 'users' }, label: 'Utilisateurs', icon: IconUsers, show: auth.hasRole('admin') },
  ]
  return all.filter((l) => l.show)
})
</script>


