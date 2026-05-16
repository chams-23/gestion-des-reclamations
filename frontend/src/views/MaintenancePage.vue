<template>
  <div class="flex flex-col items-center justify-center min-h-[400px] bg-white rounded-2xl shadow-sm border border-slate-100 p-12 text-center animate-fade-in">
    <div class="relative mb-8">
      <!-- Animated background pulse -->
      <div class="absolute inset-0 rounded-full bg-indigo-100 animate-ping opacity-25"></div>
      
      <div class="relative h-20 w-20 rounded-2xl bg-indigo-50 flex items-center justify-center text-indigo-600 shadow-inner">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 animate-pulse" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 4a2 2 0 114 0v1a1 1 0 001 1h3a1 1 0 011 1v3a1 1 0 01-1 1h-1a2 2 0 100 4h1a1 1 0 011 1v3a1 1 0 01-1 1h-3a1 1 0 01-1-1v-1a2 2 0 10-4 0v1a1 1 0 01-1 1H7a1 1 0 01-1-1v-3a1 1 0 00-1-1H4a2 2 0 110-4h1a1 1 0 001-1V7a1 1 0 011-1h3a1 1 0 001-1V4z" />
        </svg>
      </div>
    </div>

    <h1 class="text-3xl font-extrabold text-slate-900 mb-4 tracking-tight">Section en développement</h1>
    <p class="text-slate-500 text-lg max-w-md mx-auto mb-10 leading-relaxed">
      Nous travaillons d'arrache-pied pour vous proposer cette fonctionnalité. Revenez très bientôt pour découvrir les nouveautés !
    </p>

    <div class="flex flex-col items-center gap-4">
      <div class="h-1.5 w-48 bg-slate-100 rounded-full overflow-hidden">
        <div class="h-full bg-indigo-600 rounded-full animate-progress-bar"></div>
      </div>
      <span class="text-xs font-bold text-indigo-600 uppercase tracking-widest animate-pulse">
        Mise à jour en cours
      </span>
    </div>
  </div>
</template>

<style scoped>
@keyframes progress-bar {
  0% { width: 0%; transform: translateX(-100%); }
  50% { width: 70%; transform: translateX(0%); }
  100% { width: 100%; transform: translateX(100%); }
}

.animate-progress-bar {
  animation: progress-bar 2s cubic-bezier(0.4, 0, 0.2, 1) infinite;
}
</style>

