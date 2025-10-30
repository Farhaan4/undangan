<template>
  <section
    class="relative h-screen w-full flex flex-col items-center justify-center text-center overflow-hidden bg-gradient-to-br from-green-900 via-emerald-800 to-green-700"
  >
    <!-- Background Elements -->
    
    <!-- Bintang berkedip -->
    <div class="absolute inset-0">
      <div
        v-for="(star, index) in stars"
        :key="index"
        class="absolute rounded-full bg-yellow-200 animate-twinkle"
        :style="{
          top: star.top + '%',
          left: star.left + '%',
          width: star.size + 'px',
          height: star.size + 'px',
          animationDelay: star.delay + 's',
          opacity: star.opacity
        }"
      ></div>
    </div>

    <!-- Bulan sabit -->
    <div class="absolute top-12 right-12 w-32 h-32 animate-float">
      <div class="relative w-full h-full">
        <!-- Bulan -->
        <div class="absolute inset-0 bg-yellow-100 rounded-full shadow-lg shadow-yellow-200/30"></div>
        <!-- Sabit -->
        <div class="absolute top-2 left-2 w-28 h-28 bg-gradient-to-br from-green-900 via-emerald-800 to-green-700 rounded-full"></div>
      </div>
    </div>

<!-- Ketupat hias -->
<img
  src="/ketupat1.png"
  alt="Ketupat Hias"
  class="absolute top-[-14px] left-8 sm:top-[-14px] sm:left-12 w-120 sm:w-16 md:w-20 lg:w-34 h-auto animate-swing origin-top"
  style="max-width: 20vw;"
/>


    <!-- Kembang api -->
    <div
      v-for="(firework, index) in fireworks"
      :key="index"
      class="absolute animate-firework"
      :style="{
        top: firework.top + '%',
        left: firework.left + '%',
        animationDelay: firework.delay + 's'
      }"
    >
      <div class="flex space-x-1">
        <div
          v-for="n in 8"
          :key="n"
          class="w-1 h-1 rounded-full"
          :class="firework.color"
        ></div>
      </div>
    </div>

    <!-- Main Content -->
    <div class="relative z-10 space-y-8 px-6 max-w-4xl">

      <!-- Greeting -->
      <div class="animate-slide-down" style="animation-delay: 0.3s">
        <p class="text-xl md:text-2xl text-yellow-100">
          Assalamu'alaikum Warahmatullahi Wabarakatuh
        </p>
        <p class="text-lg md:text-xl text-white mt-2">
          Kepada Yth. <strong class="text-yellow-300">{{ guestName || 'Saudara/i' }}</strong>
        </p>
      </div>

      <!-- Nama Anak -->
      <div class="animate-slide-down" style="animation-delay: 0.6s">
        <h2 class="text-5xl md:text-7xl font-bold text-white mb-4 font-arabic tracking-wide">
          {{ childName }}
        </h2>
        <div class="w-32 h-1 bg-gradient-to-r from-transparent via-yellow-400 to-transparent mx-auto rounded-full"></div>
      </div>

      <!-- Pesan Undangan -->
      <div class="animate-slide-down" style="animation-delay: 0.9s">
        <p class="text-lg md:text-xl text-green-100 leading-relaxed max-w-2xl mx-auto">
    Dengan penuh rasa syukur kepada Allah SWT, kami mengundang Bapak/Ibu/Saudara/i untuk hadir dalam acara khitanan putra kami.
        </p>
      </div>


      <!-- Tombol Buka Undangan -->
      <div class="animate-slide-down" style="animation-delay: 1.5s">
        <button
          @click="$emit('next-page')"
          class="group relative bg-gradient-to-r from-yellow-400 to-yellow-500 text-green-900 font-bold text-xl py-5 px-12 rounded-full shadow-2xl hover:shadow-yellow-400/40 transition-all duration-500 overflow-hidden"
        >
          <!-- Background tombol -->
          <div class="absolute inset-0 bg-gradient-to-r from-yellow-400 to-yellow-500 group-hover:from-yellow-300 group-hover:to-yellow-400 transition-all duration-500"></div>
          
          <!-- Efek kilau -->
          <div class="absolute inset-0 bg-gradient-to-r from-transparent via-white/30 to-transparent -skew-x-12 transform translate-x-[-100%] group-hover:translate-x-[100%] transition-transform duration-1000"></div>

          <!-- Konten tombol -->
          <span class="relative z-10 flex items-center">
            Buka Undangan
            <svg class="w-6 h-6 ml-3 group-hover:translate-x-1 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"></path>
            </svg>
          </span>
        </button>
      </div>

 
    </div>

    <!-- Hiasan bawah -->
    <div class="absolute bottom-0 left-0 right-0 h-24 bg-gradient-to-t from-green-900/50 to-transparent"></div>

    <!-- Kurma hiasan -->
    <div class="absolute bottom-8 left-12 animate-bounce-slow">
      <div class="flex space-x-2">
        <div class="w-4 h-6 bg-brown-600 rounded-sm transform rotate-45"></div>
        <div class="w-4 h-6 bg-brown-700 rounded-sm transform -rotate-45"></div>
        <div class="w-4 h-6 bg-brown-800 rounded-sm transform rotate-12"></div>
      </div>
    </div>
  </section>
</template>

<script setup>
import { ref, onMounted } from 'vue'

defineProps({
  childName: String,
  guestName: String
})

// Data untuk bintang
const stars = ref([])
// Data untuk kembang api
const fireworks = ref([])

// Generate bintang
const generateStars = () => {
  const starCount = 60
  const newStars = []
  
  for (let i = 0; i < starCount; i++) {
    newStars.push({
      top: Math.random() * 100,
      left: Math.random() * 100,
      size: Math.random() * 3 + 1,
      delay: Math.random() * 5,
      opacity: Math.random() * 0.7 + 0.3
    })
  }
  stars.value = newStars
}

// Generate kembang api
const generateFireworks = () => {
  const fireworkCount = 12
  const colors = [
    'bg-yellow-400',
    'bg-red-400', 
    'bg-green-400',
    'bg-white'
  ]
  const newFireworks = []
  
  for (let i = 0; i < fireworkCount; i++) {
    newFireworks.push({
      top: Math.random() * 40 + 10,
      left: Math.random() * 80 + 10,
      delay: Math.random() * 8,
      color: colors[Math.floor(Math.random() * colors.length)]
    })
  }
  fireworks.value = newFireworks
}

onMounted(() => {
  generateStars()
  generateFireworks()
})
</script>

<style scoped>
/* Animasi bintang berkedip */
@keyframes twinkle {
  0%, 100% { 
    opacity: 0.3; 
    transform: scale(1); 
  }
  50% { 
    opacity: 1; 
    transform: scale(1.1); 
  }
}

.animate-twinkle {
  animation: twinkle 3s ease-in-out infinite;
}

/* Animasi bulan mengambang */
@keyframes float {
  0%, 100% { 
    transform: translateY(0px); 
  }
  50% { 
    transform: translateY(-10px); 
  }
}

.animate-float {
  animation: float 6s ease-in-out infinite;
}

/* Animasi kembang api */
@keyframes firework {
  0% {
    transform: scale(0);
    opacity: 1;
  }
  50% {
    transform: scale(1);
    opacity: 1;
  }
  100% {
    transform: scale(1.5);
    opacity: 0;
  }
}

.animate-firework {
  animation: firework 2s ease-out infinite;
}

/* Animasi slide down untuk konten */
@keyframes slide-down {
  0% {
    opacity: 0;
    transform: translateY(-30px);
  }
  100% {
    opacity: 1;
    transform: translateY(0);
  }
}

.animate-slide-down {
  animation: slide-down 1s ease-out forwards;
  opacity: 0;
}

/* Animasi bounce slow */
@keyframes bounce-slow {
  0%, 100% {
    transform: translateY(0);
  }
  50% {
    transform: translateY(-15px);
  }
}

.animate-bounce-slow {
  animation: bounce-slow 3s ease-in-out infinite;
}

/* Font Arabic style */
.arabic-text {
  font-family: 'Traditional Arabic', 'Scheherazade', serif;
  line-height: 1.8;
}

.font-arabic {
  font-family: 'Traditional Arabic', 'Scheherazade', serif;
  text-shadow: 0 2px 4px rgba(0, 0, 0, 0.3);
}

/* Custom scrollbar */
::-webkit-scrollbar {
  width: 8px;
}

::-webkit-scrollbar-track {
  background: rgba(255, 255, 255, 0.1);
  border-radius: 10px;
}

::-webkit-scrollbar-thumb {
  background: rgba(255, 255, 255, 0.3);
  border-radius: 10px;
}

::-webkit-scrollbar-thumb:hover {
  background: rgba(255, 255, 255, 0.5);
}

/* Animasi ayunan ketupat */
@keyframes swing {
  0%, 100% {
    transform: rotate(5deg);
  }
  50% {
    transform: rotate(-5deg);
  }
}

.animate-swing {
  animation: swing 4s ease-in-out infinite;
  transform-origin: top center;
}

</style>


