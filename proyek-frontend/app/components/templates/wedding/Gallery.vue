<template>
  <section class="bg-transparent py-12 px-4">
    <!-- Gallery Grid -->
    <div
      v-if="displayImages && displayImages.length"
      class="grid grid-cols-2 md:grid-cols-4 gap-4 max-w-6xl mx-auto"
    >
      <div
        v-for="(image, index) in displayImages"
        :key="index"
        class="relative group overflow-hidden rounded-xl shadow-lg"
      >
        <img
          :src="resolveImageUrl(image)"
          :alt="'Gallery Image ' + (index + 1)"
          class="w-full h-56 object-cover transition-transform duration-500 group-hover:scale-110"
        />

        <!-- Hover overlay -->
        <div
          class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-center justify-center"
        >
          <Icon name="mdi:magnify-plus-outline" class="text-white text-2xl" />
        </div>
      </div>
    </div>

    <!-- Jika tidak ada gambar -->
    <p
      v-else
      class="text-center text-gray-500 text-sm mt-6 italic"
    >
      No gallery images available.
    </p>
  </section>
</template>

<script setup>
import { computed } from 'vue'

const props = defineProps({
  public: {
    type: Array,
    default: () => []
  }
})

// ✅ Backend URL (ubah sesuai server kamu)
const backendUrl = import.meta.env.VITE_BACKEND_URL || 'http://127.0.0.1:8000'

// Menyiapkan daftar gambar untuk ditampilkan
const displayImages = computed(() => {
  // Jika backend mengirim array of string (misal: ["storage/gallery1.jpg", "storage/gallery2.jpg"])
  if (Array.isArray(props.public)) {
    return props.public
  }
  // Jika bukan array, coba ambil semua field yang mengandung nama foto
  if (typeof props.public === 'object') {
    return Object.values(props.public).filter(img => typeof img === 'string' && img.trim() !== '')
  }
  return []
})

// Mengubah path agar bisa diakses dari backend
const resolveImageUrl = (path) => {
  if (!path) return '/wedding1.png'
  // Jika path sudah berupa URL penuh (http/https), langsung pakai
  if (path.startsWith('http')) return path
  // Jika path dari storage, tambahkan prefix backend
  return `${backendUrl}/${path.replace(/^\/+/, '')}`
}
</script>

<style scoped>
img {
  transition: transform 0.4s ease, opacity 0.4s ease;
}
</style>
