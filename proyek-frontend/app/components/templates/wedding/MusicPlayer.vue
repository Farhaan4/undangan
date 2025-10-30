<template>
  <div class="p-6 bg-white shadow rounded-lg flex flex-col items-center">
    <h2 class="text-xl font-bold mb-4">Music Player</h2>
    <audio controls autoplay loop class="w-full">
      <source src="/music/wedding-song.mp3" type="audio/mpeg" />
      Browser Anda tidak mendukung pemutar musik.
    </audio>
  </div>
</template>

<script setup>
// cukup minimalis, bisa ditambahkan playlist kalau mau
</script>
