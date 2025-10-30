<template>
  <section
    class="h-screen w-full flex flex-col items-center justify-center text-center bg-gradient-to-b from-green-100 via-emerald-100 to-green-200 px-4"
  >
    <div class="max-w-md bg-white/70 backdrop-blur-md rounded-2xl shadow-xl p-8 space-y-4 border border-green-200">
      <h2 class="text-3xl font-semibold text-emerald-700">Acara Khitanan</h2>
      <p class="text-gray-700 text-lg">
        Dengan hormat kami mengundang Anda untuk hadir pada:
      </p>
      <div class="text-left text-gray-700 text-lg space-y-1">
        <p><strong>📅 Hari/Tanggal:</strong> {{ hari_tanggal_acara }}</p>
        <p><strong>🕓 Waktu:</strong> {{ waktu }}</p>
        <p><strong>📍 Alamat:</strong> {{ alamat }}</p>
      </div>
    </div>
  </section>
</template>

<script setup>
defineProps({
  hari_tanggal_acara: String,
  waktu: String,
  alamat: String
})
</script>
