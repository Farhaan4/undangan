<template>
  <div
    class="min-h-screen w-full flex flex-col items-center justify-center bg-center bg-no-repeat text-center relative overflow-hidden"
    :style="{
      backgroundImage: `url('/home1.png')`,
      backgroundSize: 'contain',
      backgroundColor: '#1e3a8a'
    }"
  >
    <!-- Konten Utama: Kurangi space-y untuk elemen lebih dekat, tambah mt- untuk geser ke bawah -->
    <div class="relative z-10 flex flex-col items-center justify-center space-y-4 px-6 max-w-2xl mx-auto mt-16 md:mt-20">

      <!-- Judul: Pastikan centered dengan mx-auto -->
      <div class="flex flex-col items-center space-y-2 mt-4 md:mt-6 mx-auto">
        <h2 class="text-yellow-300 font-cursive text-5xl md:text-6xl tracking-wide drop-shadow-2xl">
          Undangan
        </h2>
        <h1 class="text-white font-serif text-4xl md:text-5xl font-bold tracking-widest drop-shadow-2xl">
          TASYAKURAN KHITAN
        </h1>
      </div>

      <!-- Nama Tamu: Geser lebih ke bawah dengan mt- lebih besar -->
      <!-- Nama Tamu: Background lebih LEBAR ke samping -->
<div 
  class="bg-black/40 backdrop-blur-sm text-white 
         px-12 py-4 md:px-20 
         rounded-full shadow-lg border border-white/20 
         mt-16 md:mt-20 
         w-auto min-w-[280px] md:min-w-[320px] 
         text-center"
>
  <p class="text-lg md:text-xl leading-tight">
    Kepada Yth.<br />
    <span class="font-semibold text-yellow-300 text-xl md:text-2xl drop-shadow-md">
      {{ guestName || 'Tamu Undangan' }}
    </span>
  </p>
</div>

      <!-- Tombol: Kurangi mt- untuk lebih dekat dengan nama tamu -->
      <button
        @click="$emit('next-page')"
        class="relative text-white font-bold text-xl md:text-2xl tracking-wide bg-no-repeat bg-center bg-contain px-20 py-8 rounded-full transition-all duration-300 hover:scale-105 focus:outline-none drop-shadow-xl mt-2 md:mt-4"
        :style="{ backgroundImage: `url('/nickname.png')` }"
      >
        OPEN INVITATION
      </button>
    </div>
  </div>
</template>

<script setup>
defineProps({
  guestName: String
})

defineEmits(['next-page'])
</script>

<style scoped>
/* Import Google Fonts */
@import url('https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Dancing+Script:wght@600&display=swap');

.font-serif {
  font-family: 'Playfair Display', Georgia, serif;
}

.font-cursive {
  font-family: 'Dancing Script', cursive;
}

/* Text shadow kuat agar tetap terbaca di atas gambar kompleks */
.drop-shadow-2xl {
  text-shadow: 
    0 2px 4px rgba(0, 0, 0, 0.6),
    0 4px 8px rgba(0, 0, 0, 0.5);
}

button {
  text-shadow: 
    0 2px 4px rgba(0, 0, 0, 0.7),
    0 4px 8px rgba(0, 0, 0, 0.6);
  filter: drop-shadow(0 4px 12px rgba(0, 0, 0, 0.4));
}

button:hover {
  filter: drop-shadow(0 6px 16px rgba(0, 0, 0, 0.5));
  transform: translateY(-2px) scale(1.05);
}
</style>