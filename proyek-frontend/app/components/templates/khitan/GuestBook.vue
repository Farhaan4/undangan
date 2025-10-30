<!-- components/shared/GuestBook.vue -->
<template>
  <div class="min-h-screen w-full relative bg-gradient-to-br from-blue-900 via-blue-800 to-blue-900 overflow-x-hidden overflow-y-auto">

    <!-- Background Pattern -->
    <div class="absolute inset-0 bg-pattern opacity-30"></div>
    
    <!-- Main Content -->
    <div class="relative z-10 h-full flex items-center justify-center px-6 py-18">
      <div class="w-full max-w-6xl mx-auto">
        
        <!-- Title -->
        <div class="text-center mb-8 animate-fade-in-down">
          <h1 class="text-yellow-400 text-4xl md:text-5xl font-bold mb-4 font-script">
            Do'a & Ucapan
          </h1>
        </div>
        
        <!-- Main Content Grid -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 h-full max-h-[600px]">
          
          <!-- Left Side - Input Form -->
          <div class="animate-fade-in-left animation-delay-300">
            <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-8 border border-yellow-400/30 h-full">
              <h2 class="text-yellow-400 text-2xl font-bold mb-6">Say Something!</h2>
              
              <form @submit.prevent="submitMessage" class="space-y-6">
                <!-- Name Input -->
                <div>
                  <label class="block text-white text-sm font-medium mb-2">Name</label>
                  <input
                    v-model="form.name"
                    type="text"
                    required
                    class="w-full px-4 py-3 bg-white/90 text-blue-900 rounded-lg border border-transparent focus:border-yellow-400 focus:ring-2 focus:ring-yellow-400/20 transition-all duration-300 placeholder-blue-400"
                    placeholder="Enter your name"
                  />
                </div>
                
                <!-- Message Input -->
                <div>
                  <label class="block text-white text-sm font-medium mb-2">Message</label>
                  <textarea
                    v-model="form.message"
                    required
                    rows="4"
                    class="w-full px-4 py-3 bg-white/90 text-blue-900 rounded-lg border border-transparent focus:border-yellow-400 focus:ring-2 focus:ring-yellow-400/20 transition-all duration-300 resize-none placeholder-blue-400"
                    placeholder="Write your message or prayer..."
                  ></textarea>
                </div>
                
                <!-- Attendance Selection -->
                <div>
                  <label class="block text-white text-sm font-medium mb-3">Attendance</label>
                  <div class="flex space-x-2">
                    <button
                      v-for="option in attendanceOptions"
                      :key="option.value"
                      type="button"
                      @click="form.attendance = option.value"
                      :class="[
                        'px-6 py-2 rounded-full font-medium transition-all duration-300',
                        form.attendance === option.value
                          ? 'bg-yellow-400 text-blue-900'
                          : 'bg-white/20 text-white hover:bg-white/30'
                      ]"
                    >
                      {{ option.label }}
                    </button>
                  </div>
                </div>
                
                <!-- Submit Button -->
                <button
                  type="submit"
                  :disabled="isSubmitting"
                  class="w-full bg-yellow-400 hover:bg-yellow-500 disabled:bg-yellow-400/50 text-blue-900 font-bold py-3 px-6 rounded-full transition-all duration-300 transform hover:scale-105 disabled:transform-none disabled:cursor-not-allowed"
                >
                  <span v-if="!isSubmitting">Send Now !</span>
                  <span v-else class="flex items-center justify-center">
                    <svg class="animate-spin -ml-1 mr-2 h-4 w-4" fill="none" viewBox="0 0 24 24">
                      <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                      <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                    Sending...
                  </span>
                </button>
              </form>
              
              <!-- Success Message -->
              <div v-if="showSuccess" class="mt-4 p-3 bg-green-500/20 border border-green-400 rounded-lg">
                <p class="text-green-400 text-sm">Thank you for your message!</p>
              </div>
            </div>
          </div>
          
          <!-- Right Side - Messages List -->
          <div class="animate-fade-in-right animation-delay-300">
            <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-8 border border-yellow-400/30 h-full overflow-hidden">
              <div class="h-full flex flex-col">
                <div class="flex-1 overflow-y-auto scrollbar-thin scrollbar-thumb-yellow-400/50 scrollbar-track-transparent">
                  <div class="space-y-4">
                    
                    <!-- Messages from Backend -->
                    <div 
                      v-for="message in messages" 
                      :key="message.id"
                      class="bg-white/5 rounded-lg p-4 border border-white/10 hover:border-yellow-400/30 transition-all duration-300"
                    >
                      <div class="flex items-start justify-between mb-2">
                        <div class="flex items-center space-x-3">
                          <div class="w-8 h-8 bg-yellow-400 rounded-full flex items-center justify-center">
                            <span class="text-blue-900 text-sm font-bold">
                              {{ message.nama.charAt(0).toUpperCase() }}
                            </span>
                          </div>
                          <div>
                            <h4 class="text-yellow-400 font-semibold">{{ message.nama }}</h4>
                            <p class="text-white/60 text-xs">{{ formatTime(message.created_at) }}</p>
                          </div>
                        </div>
                        <span 
                          :class="getAttendanceBadge(message.status_kehadiran)"
                        >
                          {{ formatAttendanceLabel(message.status_kehadiran) }}
                        </span>
                      </div>
                      <p class="text-white text-sm leading-relaxed">{{ message.pesan }}</p>
                    </div>

                    <!-- Empty State -->
                    <div v-if="!messages.length" class="text-center py-8 text-white/50">
                      <p>Belum ada ucapan...</p>
                    </div>
                    
                  </div>
                </div>
              </div>
            </div>
          </div>
          
        </div>
      </div>
    </div>
    
    <!-- Decorative Elements -->
    <div class="absolute inset-0 pointer-events-none overflow-hidden">
      <!-- Top left decoration -->
      <div class="absolute top-8 left-8 opacity-20">
        <svg viewBox="0 0 50 50" class="w-12 h-12 text-yellow-400">
          <circle cx="25" cy="25" r="20" fill="none" stroke="currentColor" stroke-width="2"/>
          <path d="M15 25 L25 15 L35 25 L25 35 Z" fill="currentColor"/>
        </svg>
      </div>
      
      <!-- Top right decoration -->
      <div class="absolute top-8 right-8 opacity-20">
        <svg viewBox="0 0 50 50" class="w-12 h-12 text-yellow-400">
          <rect x="10" y="10" width="30" height="30" fill="none" stroke="currentColor" stroke-width="2" rx="5"/>
          <circle cx="25" cy="25" r="8" fill="currentColor"/>
        </svg>
      </div>
      
      <!-- Bottom decorations -->
      <div class="absolute bottom-8 left-1/2 transform -translate-x-1/2 opacity-10">
        <div class="flex space-x-2">
          <div class="w-2 h-2 bg-yellow-400 rounded-full"></div>
          <div class="w-2 h-2 bg-yellow-400 rounded-full"></div>
          <div class="w-2 h-2 bg-yellow-400 rounded-full"></div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import { useRoute, useRuntimeConfig } from '#app'

// Config & Route
const route = useRoute()
const config = useRuntimeConfig()
const backendUrl = config.public.apiBaseUrl
const invitationCode = route.params.code || '';
const guest = route.query.code

// Props
const props = defineProps({
  messages: {
    type: Array,
    required: false,
    default: () => []
  }
})




// Reactive State
const form = ref({
  name: '',
  message: '',
  attendance: 'hadir'
})

const isSubmitting = ref(false)
const showSuccess = ref(false)

const attendanceOptions = [
  { value: 'hadir', label: 'Hadir' },
  { value: 'mungkin', label: 'Mungkin' },
  { value: 'tidak_hadir', label: 'Tidak Hadir' }
]

const messages = ref([])

// === HELPER FUNCTIONS ===
const formatTime = (timestamp) => {
  if (!timestamp) return 'Baru saja'
  const now = new Date()
  const date = new Date(timestamp)
  const diffMs = now - date
  const diffMins = Math.floor(diffMs / 60000)
  const diffHours = Math.floor(diffMs / 3600000)
  const diffDays = Math.floor(diffMs / 86400000)

  if (diffMins < 1) return 'Baru saja'
  if (diffMins < 60) return `${diffMins} menit lalu`
  if (diffHours < 24) return `${diffHours} jam lalu`
  if (diffDays < 7) return `${diffDays} hari lalu`
  return date.toLocaleDateString('id-ID')
}

const getAttendanceBadge = (status) => {
  const map = {
    'hadir': 'px-2 py-1 rounded-full text-xs font-medium bg-green-500/20 text-green-400 border border-green-400/50',
    'mungkin': 'px-2 py-1 rounded-full text-xs font-medium bg-yellow-500/20 text-yellow-400 border border-yellow-400/50',
    'tidak_hadir': 'px-2 py-1 rounded-full text-xs font-medium bg-red-500/20 text-red-400 border border-red-400/50'
  }
  return map[status] || 'px-2 py-1 rounded-full text-xs font-medium bg-gray-500/20 text-gray-400 border border-gray-400/50'
}

const formatAttendanceLabel = (status) => {
  const map = {
    'hadir': 'Hadir',
    'mungkin': 'Mungkin',
    'tidak_hadir': 'Tidak Hadir'
  }
  return map[status] || status
}

// === TAMBAHKAN FUNGSI FETCH ===
const fetchMessages = async () => {
  if (!invitationCode) return
  try {
    const response = await fetch(`${backendUrl}/api/rsvp/${invitationCode}`)
    if (response.ok) {
      const result = await response.json()
      messages.value = result.data || []
    }
  } catch (error) {
    console.error('Gagal mengambil pesan:', error)
  }
}

// Fungsi untuk mengirim data RSVP ke backend
const submitMessage = async () => {
  if (!form.value.name || !form.value.message) {
    alert('Nama dan ucapan harus diisi!');
    return;
  }

  try {
    console.log('POST to:', `${backendUrl}/api/rsvp/${invitationCode}`, {
      nama: form.value.name,
      pesan: form.value.message,
      status_kehadiran: form.value.attendance,
    });
    const response = await fetch(`${backendUrl}/api/rsvp/${invitationCode}`, {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
      },
      body: JSON.stringify({
        nama: form.value.name,
        pesan: form.value.message,
        status_kehadiran: form.value.attendance,
      }),
    });

    if (!response.ok) {
      throw new Error(`Gagal menyimpan RSVP`);
    }

    const result = await response.json();
    messages.value.push(result.data);
    form.value = { name: '', message: '', attendance: 'hadir' };
    alert(result.message);
  } catch (error) {
    console.error('Error menyimpan RSVP:', error);
    alert('Terjadi kesalahan saat menyimpan RSVP.');
  }
};


// === LIFECYCLE ===
onMounted(async () => {
  // Gunakan props dulu (SSR)
  if (props.data?.messages && Array.isArray(props.data.messages)) {
    messages.value = props.data.messages
  }

  // Selalu fetch dari API
  await fetchMessages()
})
</script>

<style scoped>
/* Background Pattern */
.bg-pattern {
  background-image: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="islamic" x="0" y="0" width="25" height="25" patternUnits="userSpaceOnUse"><g fill="none" stroke="rgba(255,255,255,0.1)" stroke-width="0.5"><path d="M12.5 0 L25 12.5 L12.5 25 L0 12.5 Z M6.25 6.25 L18.75 6.25 L18.75 18.75 L6.25 18.75 Z"/><circle cx="12.5" cy="12.5" r="3"/></g></pattern></defs><rect width="100%" height="100%" fill="url(%23islamic)"/></svg>');
}

/* Animations */
@keyframes fadeInDown {
  from { opacity: 0; transform: translateY(-30px); }
  to { opacity: 1; transform: translateY(0); }
}
@keyframes fadeInLeft {
  from { opacity: 0; transform: translateX(-30px); }
  to { opacity: 1; transform: translateX(0); }
}
@keyframes fadeInRight {
  from { opacity: 0; transform: translateX(30px); }
  to { opacity: 1; transform: translateX(0); }
}

.animate-fade-in-down { animation: fadeInDown 0.8s ease-out forwards; }
.animate-fade-in-left { animation: fadeInLeft 0.8s ease-out forwards; }
.animate-fade-in-right { animation: fadeInRight 0.8s ease-out forwards; }
.animation-delay-300 { animation-delay: 0.3s; opacity: 0; animation-fill-mode: forwards; }

/* Custom fonts */
.font-script {
  font-family: 'Times New Roman', serif;
  font-style: italic;
}

/* Custom Scrollbar */
.scrollbar-thin { scrollbar-width: thin; }
.scrollbar-thin::-webkit-scrollbar { width: 4px; }
.scrollbar-thin::-webkit-scrollbar-track { background: transparent; }
.scrollbar-thin::-webkit-scrollbar-thumb {
  background-color: rgba(251, 191, 36, 0.5);
  border-radius: 2px;
}
.scrollbar-thin::-webkit-scrollbar-thumb:hover {
  background-color: rgba(251, 191, 36, 0.7);
}

/* Responsive Fixes */
@media (max-width: 1024px) {
  .grid-cols-1.lg\:grid-cols-2 { grid-template-columns: 1fr; }
  .max-h-\[600px\] { max-height: none; }
}
@media (max-width: 640px) {
  .text-4xl.md\:text-5xl { font-size: 2rem; }
  .px-8 { padding: 1rem; }
  .py-8 { padding: 1rem 0; }
  .flex.space-x-2 { flex-wrap: wrap; gap: 0.5rem; }
  .px-6 { padding-left: 0.75rem; padding-right: 0.75rem; }
}
@media (max-width: 480px) {
  .grid { gap: 1rem; }
  .px-4 { padding-left: 0.75rem; padding-right: 0.75rem; }
}
</style>