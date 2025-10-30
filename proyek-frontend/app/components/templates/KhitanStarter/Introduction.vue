<template>
  <section
    class="h-screen w-full flex flex-col items-center justify-center text-center bg-gradient-to-br from-emerald-50 via-green-100 to-emerald-200 px-4"
  >
    <div class="max-w-2xl space-y-6">
      <h2 class="text-4xl font-semibold text-emerald-700">Assalamu’alaikum</h2>
      <p class="text-gray-700 text-lg leading-relaxed">
        Dengan penuh rasa syukur ke hadirat Allah SWT, kami bermaksud
        mengundang Bapak/Ibu/Saudara/i untuk menghadiri acara khitanan putra
        kami:
      </p>
      <h3 class="text-3xl font-bold text-emerald-800">{{ nama_lengkap }}</h3>
      <p class="text-gray-700 text-lg">
        Putra dari {{ nama_bapak }} & {{ nama_ibu }}
      </p>
    </div>
  </section>
</template>

<script setup>
defineProps({
  nama_lengkap: String,
  nama_bapak: String,
  nama_ibu: String
})
</script>
