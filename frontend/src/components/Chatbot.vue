<template>
  <div class="fixed bottom-6 right-6 z-50 flex flex-col items-end">
    <!-- Chat Window -->
    <transition name="chat-slide">
      <div v-if="isOpen" class="mb-4 w-80 sm:w-96 h-[500px] bg-white rounded-2xl shadow-2xl border border-slate-200 flex flex-col overflow-hidden animate-fade-in">
        <!-- Header -->
        <div class="bg-indigo-600 p-4 flex items-center justify-between text-white">
          <div class="flex items-center gap-3">
            <div class="h-10 w-10 rounded-full bg-white/20 flex items-center justify-center">
              <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z" />
              </svg>
            </div>
            <div>
              <h3 class="font-bold text-sm">Assistant Support</h3>
              <p class="text-[10px] text-indigo-100 flex items-center gap-1">
                <span class="h-1.5 w-1.5 rounded-full bg-emerald-400 animate-pulse"></span>
                En ligne
              </p>
            </div>
          </div>
          <button @click="isOpen = false" class="hover:bg-white/10 p-1 rounded-lg transition-colors">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
              <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd" />
            </svg>
          </button>
        </div>

        <!-- Messages -->
        <div class="flex-1 overflow-y-auto p-4 space-y-4 bg-slate-50" ref="messageContainer">
          <div v-for="(msg, index) in messages" :key="index" :class="['flex', msg.isUser ? 'justify-end' : 'justify-start']">
            <div :class="['max-w-[80%] p-3 rounded-2xl text-sm shadow-sm transition-all', 
              msg.isUser ? 'bg-indigo-600 text-white rounded-tr-none' : 'bg-white text-slate-700 border border-slate-100 rounded-tl-none']">
              {{ msg.text }}
            </div>
          </div>
          
          <!-- Typing Indicator -->
          <div v-if="isTyping" class="flex justify-start">
            <div class="bg-white border border-slate-100 p-3 rounded-2xl rounded-tl-none flex gap-1 items-center shadow-sm">
              <span class="w-1.5 h-1.5 bg-slate-300 rounded-full animate-bounce"></span>
              <span class="w-1.5 h-1.5 bg-slate-300 rounded-full animate-bounce" style="animation-delay: 0.2s"></span>
              <span class="w-1.5 h-1.5 bg-slate-300 rounded-full animate-bounce" style="animation-delay: 0.4s"></span>
            </div>
          </div>

          <!-- Re-pushed Questions (Suggestions) -->
          <transition name="fade">
            <div v-if="!isTyping && messages[messages.length - 1]?.isUser === false" class="pt-2 space-y-2 animate-slide-up">
              <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest ml-1">Suggestions</p>
              <div class="flex flex-wrap gap-2">
                <button v-for="faq in faqs" :key="faq.q" @click="askQuestion(faq.q)" 
                  class="text-[11px] bg-white hover:bg-indigo-50 hover:text-indigo-600 px-3 py-1.5 rounded-full transition-all text-slate-600 font-bold border border-slate-200 shadow-sm hover:shadow-md active:scale-95">
                  {{ faq.q }}
                </button>
              </div>
            </div>
          </transition>
        </div>

        <!-- Input -->
        <div class="p-4 bg-white border-t border-slate-100">
          <form @submit.prevent="sendMessage" class="relative">
            <input 
              v-model="userInput" 
              placeholder="Écrivez votre message..." 
              class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 pr-12 text-sm focus:ring-2 focus:ring-indigo-500/10 focus:border-indigo-500 outline-none transition-all"
            />
            <button type="submit" class="absolute right-2 top-1/2 -translate-y-1/2 text-indigo-600 hover:bg-indigo-50 p-1.5 rounded-lg transition-colors">
              <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                <path d="M10.894 2.553a1 1 0 00-1.788 0l-7 14a1 1 0 001.169 1.409l5-1.429A1 1 0 009 15.571V11a1 1 0 112 0v4.571a1 1 0 00.725.962l5 1.428a1 1 0 001.17-1.408l-7-14z" />
              </svg>
            </button>
          </form>
        </div>
      </div>
    </transition>

    <!-- Toggle Button -->
    <button @click="isOpen = !isOpen" 
      class="h-14 w-14 bg-indigo-600 text-white rounded-full shadow-lg shadow-indigo-200 flex items-center justify-center hover:scale-110 active:scale-95 transition-all duration-300">
      <svg v-if="!isOpen" xmlns="http://www.w3.org/2000/svg" class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z" />
      </svg>
      <svg v-else xmlns="http://www.w3.org/2000/svg" class="h-7 w-7" viewBox="0 0 20 20" fill="currentColor">
        <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
      </svg>
    </button>
  </div>
</template>

<script setup>
import { ref, watch, nextTick } from 'vue'

const isOpen = ref(false)
const userInput = ref('')
const isTyping = ref(false)
const messageContainer = ref(null)

const messages = ref([
  { text: "Bonjour ! Je suis votre assistant. Comment puis-je vous aider aujourd'hui ?", isUser: false }
])

const faqs = [
  { q: "Temps de traitement ?", a: "En général, une réclamation est traitée sous 48h à 72h ouvrées selon sa complexité." },
  { q: "Comment créer une réclamation ?", a: "Allez dans l'onglet 'Nouvelle réclamation' dans le menu latéral, remplissez le formulaire et validez." },
  { q: "Suivre mon dossier ?", a: "Toutes vos réclamations sont listées dans l'onglet 'Réclamations'. Vous pouvez cliquer sur 'Détails' pour voir l'avancement." },
  { q: "Qui traite ma demande ?", a: "Un agent spécialisé sera affecté à votre dossier dès sa réception." }
]

const scrollToBottom = async () => {
  await nextTick()
  if (messageContainer.value) {
    messageContainer.value.scrollTop = messageContainer.value.scrollHeight
  }
}

const askQuestion = (q) => {
  userInput.value = q
  sendMessage()
}

const sendMessage = () => {
  if (!userInput.value.trim()) return

  const text = userInput.value
  messages.value.push({ text, isUser: true })
  userInput.value = ''
  scrollToBottom()

  isTyping.value = true
  
  // Simulate AI response logic
  setTimeout(() => {
    let response = "Désolé, je n'ai pas compris votre demande. Vous pouvez essayer de reformuler ou choisir une question fréquente."
    
    const normalizedText = text.toLowerCase()
    const foundFaq = faqs.find(faq => normalizedText.includes(faq.q.toLowerCase()) || normalizedText.includes("temps") || normalizedText.includes("combien de temps"))
    
    if (foundFaq) {
      response = foundFaq.a
    } else if (normalizedText.includes("bonjour") || normalizedText.includes("salut")) {
      response = "Bonjour ! Comment puis-je vous assister ?"
    }

    messages.value.push({ text: response, isUser: false })
    isTyping.value = false
    scrollToBottom()
  }, 1000)
}

watch(isOpen, (val) => {
  if (val) scrollToBottom()
})

watch(isTyping, (val) => {
  if (!val) {
    setTimeout(scrollToBottom, 100)
  }
})
</script>

<style scoped>
.chat-slide-enter-active, .chat-slide-leave-active {
  transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
}
.chat-slide-enter-from, .chat-slide-leave-to {
  opacity: 0;
  transform: translateY(20px) scale(0.95);
}

::-webkit-scrollbar {
  width: 4px;
}
</style>
