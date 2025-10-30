<template>
  <section
    class="h-screen w-full flex flex-col items-center justify-center text-center bg-gradient-to-b from-green-100 via-emerald-100 to-green-200 px-4"
  >
    <div class="max-w-2xl space-y-6">
      <h2 class="text-4xl font-semibold text-emerald-700">Terima Kasih 🙏</h2>
      <p class="text-gray-700 text-lg">
        Terima kasih telah meluangkan waktu untuk melihat undangan khitan
        <strong>{{ childName }}</strong>.
      </p>
      <p class="text-gray-600 text-lg">
        Kami berharap kehadiran dan doa restu dari Anda. Semoga Allah SWT
        memberikan keberkahan kepada kita semua.
      </p>
      <button
        @click="shareInvitation"
        class="mt-6 bg-gradient-to-br from-emerald-600 to-green-700 text-white px-8 py-3 rounded-full shadow-lg hover:scale-105 transition-transform"
      >
        Bagikan Undangan 📤
      </button>
    </div>
  </section>
</template>

<script setup>
const props = defineProps({
  childName: String,
  jsonData: Object
})

const shareInvitation = () => {
  const url = window.location.href
  if (navigator.share) {
    navigator.share({
      title: 'Undangan Khitan',
      text: `Undangan Khitan ${props.childName}`,
      url
    })
  } else {
    navigator.clipboard.writeText(url)
    alert('Link undangan disalin ke clipboard 📋')
  }
}
</script>
