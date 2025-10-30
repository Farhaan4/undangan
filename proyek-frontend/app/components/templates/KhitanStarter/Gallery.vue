<template>
  <section
    class="h-screen w-full flex flex-col items-center justify-center bg-gradient-to-tr from-emerald-50 via-green-100 to-emerald-200 px-4"
  >
    <div class="max-w-4xl w-full text-center space-y-6">
      <h2 class="text-3xl font-semibold text-emerald-700">Galeri</h2>
      <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
        <img
          v-for="(img, i) in images"
          :key="i"
          :src="img"
          alt="Gallery Image"
          class="rounded-xl shadow-md hover:scale-105 transition-transform duration-300 object-cover w-full h-48 md:h-56"
        />
      </div>
    </div>
  </section>
</template>

<script setup>
defineProps({
  images: Array
})
</script>
