<!-- components/undangan/undangan-khitan-premium.vue -->
<template>
  <div
    class="min-h-screen bg-gradient-to-b from-blue-100 via-blue-200 to-blue-300 relative overflow-hidden"
  >
    <!-- ================= NAVIGATION ================= -->
    <nav
      v-if="currentSection !== 'landing'"
      class="absolute top-4 left-1/2 transform -translate-x-1/2 z-20"
    >
      <ul
        class="flex space-x-6 bg-white/40 backdrop-blur-md px-6 py-3 rounded-full shadow-md text-sm font-semibold text-gray-800"
      >
        <li>
          <button @click="switchSection('introduction')" :class="navClass('introduction')">
            Intro
          </button>
        </li>
        <li>
          <button @click="switchSection('event')" :class="navClass('event')">
            Event
          </button>
        </li>
        <li>
          <button @click="switchSection('gallery')" :class="navClass('gallery')">
            Gallery
          </button>
        </li>
        <li>
          <button @click="switchSection('say')" :class="navClass('say')">
            Guest Book
          </button>
        </li>
        <li>
          <button @click="switchSection('thanks')" :class="navClass('thanks')">
            Thanks
          </button>
        </li>
      </ul>
    </nav>

    <!-- ================= MUSIK CONTROL ================= -->
    <div class="fixed bottom-4 left-4 z-30" v-if="currentSection !== 'landing' && musicUrl">
      <button
        @click="toggleMusic"
        class="bg-blue-600 p-3 rounded-full text-white shadow-lg hover:bg-blue-700 transition"
      >
        {{ isPlaying ? '⏸️' : '▶️' }}
      </button>
      <audio ref="audioPlayer" :src="musicUrl" loop></audio>
    </div>

    <!-- ================= MAIN CONTENT ================= -->
    <main
      class="relative z-10 min-h-screen flex items-center justify-center p-4 transition-all duration-700 ease-in-out"
    >
      <!-- Landing -->
      <KhitanA
        v-if="currentSection === 'landing'"
        :childName="formData.nama_panggilan"
        :guestName="guestName"
        @next-page="goToIntroduction"
      />

      <!-- Introduction -->
      <KhitanIntroduction
        v-if="currentSection === 'introduction'"
        :form="formData"
      />

      <!-- Event -->
      <KhitanEvent
        v-if="currentSection === 'event'"
        :hari_tanggal_acara="formData.hari_tanggal_acara"
        :waktu="formData.waktu"
        :alamat="formData.alamat"
        :link_gmaps="formData.link_gmaps"
        :hitung_mundur_mulai="formData.hitung_mundur_mulai"
        :hari_tanggal_syukuran="formData.hari_tanggal_syukuran"
        :waktu_syukuran="formData.waktu_syukuran"
        :alamat_syukuran="formData.alamat_syukuran"
        :link_gmaps_syukuran="formData.link_gmaps_syukuran"
        :hitung_mundur_selesai="formData.hitung_mundur_selesai"
      />

      <!-- Gallery -->
      <KhitanGallery
        v-if="currentSection === 'gallery'"
        :images="galleryImages"
      />

      <!-- Guest Book -->
      <KhitanSay
        v-if="currentSection === 'say'"
        :guestName="guestName"
        :messages="messages"
        @addMessage="addMessage"
      />

      <!-- Thank You -->
      <KhitanThankYou
        v-if="currentSection === 'thanks'"
        :childName="formData.nama_panggilan"
        :jsonData="formData"
      />
    </main>
  </div>
</template>

<script setup>
import { ref, computed, nextTick, onMounted } from 'vue'
import { useRuntimeConfig } from '#app'
import KhitanA from '~/components/templates/khitan/KhitanA.vue'
import KhitanIntroduction from '~/components/templates/khitan/Introduction.vue'
import KhitanEvent from '~/components/templates/khitan/Event.vue'
import KhitanGallery from '~/components/templates/khitan/Gallery.vue'
import KhitanSay from '~/components/templates/khitan/GuestBook.vue'
import KhitanThankYou from '~/components/templates/khitan/ThankYou.vue'

const props = defineProps({
  data: { type: Object, required: true },
  tamu: { type: Object, required: true }
})

const config = useRuntimeConfig()
const backendUrl = config.public.apiBaseUrl

// Form Data
const formData = computed(() => props.data.form || {})

// Guest Name (dengan fallback)
const guestName = computed(() => props.tamu?.nama_tamu || 'Tamu Undangan')

// Gallery Images - fix logic
const galleryImages = computed(() => {
  const fotos = formData.value.foto
  const base = `${backendUrl}/storage/`

  if (Array.isArray(fotos)) {
    return fotos.filter(Boolean).map(img => `${base}${img}`)
  }

  return [
    formData.value.foto_1,
    formData.value.foto_2,
    formData.value.foto_3,
    formData.value.foto_4,
    formData.value.foto_5
  ]
    .filter(Boolean)
    .map(img => `${backendUrl}/${img}`)
})

// Messages (HANYA SATU DEFINISI!)
const messages = ref(props.data.rsvp || [])

// Current Section
const currentSection = ref('landing')

// Switch Section
const switchSection = (section) => {
  currentSection.value = section
  if (section === 'introduction') {
    startMusicAuto() // Auto play saat masuk intro
  }
}

const goToIntroduction = () => {
  switchSection('introduction')
}

// Music
const audioPlayer = ref(null)
const isPlaying = ref(false)

const musicUrl = computed(() => {
  const link = formData.value.link_music
  return link ? `${backendUrl}/${link}` : ''
})

const toggleMusic = async () => {
  if (!audioPlayer.value || !musicUrl.value) return

  try {
    if (isPlaying.value) {
      audioPlayer.value.pause()
    } else {
      await audioPlayer.value.play()
    }
    isPlaying.value = !isPlaying.value
  } catch (err) {
    console.warn('Autoplay dicegah browser:', err)
    isPlaying.value = false
  }
}

const startMusicAuto = async () => {
  if (!musicUrl.value || !audioPlayer.value || isPlaying.value) return

  await nextTick() // Tunggu audio ter-mount
  try {
    await audioPlayer.value.play()
    isPlaying.value = true
  } catch (err) {
    console.warn('Autoplay dicegah. User harus interaksi dulu.')
  }
}

// Add Message
const addMessage = (msg) => {
  messages.value.push(msg)
}

// Nav Active Class
const navClass = (section) =>
  currentSection.value === section
    ? 'text-blue-800 underline decoration-2 underline-offset-4'
    : 'hover:text-blue-700 transition'

// Optional: Auto play saat masuk intro (setelah user klik landing)
onMounted(() => {
  if (currentSection.value === 'introduction') {
    startMusicAuto()
  }
})
</script>

<style scoped>
html, body, #__nuxt, [data-v-app] {
  width: 100%;
  height: 100%;
  margin: 0;
  padding: 0;
  overflow: hidden;
  background: none;
}

.min-h-screen {
  width: 100vw;
  min-height: 100vh;
  margin: 0;
  padding: 0;
  overflow: hidden;
}

/* Smooth transition */
main {
  transition: all 0.7s cubic-bezier(0.4, 0, 0.2, 1);
}
</style>