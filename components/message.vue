<!-- The letter the pigeon carried, opened on click. -->
<template>
  <div class="text-center">
    <button
      v-if="!open"
      type="button"
      class="rounded-xl bg-[var(--stamp)] px-6 py-4 text-lg font-semibold text-white hover:brightness-110"
      @click="open = true"
    >
      Ouvrir la lettre
    </button>
    <div v-else class="paper mx-auto max-w-xl rounded-md p-6 text-left sm:p-8">
      <p class="serif whitespace-pre-line text-2xl leading-snug"><slot /></p>
      <p v-if="from" class="mt-5 text-right text-[var(--muted)]">— {{ from }}</p>
    </div>
  </div>
</template>

<script setup>
defineProps({ from: { type: String, default: "" } });
const open = ref(false);
</script>

<style scoped>
.paper {
  background: #fff;
  border: 1px solid var(--line);
  animation: unfold 0.8s cubic-bezier(0.2, 0.8, 0.2, 1);
  transform-origin: top;
}
@keyframes unfold {
  from {
    opacity: 0;
    transform: scaleY(0.2) translateY(-1rem);
  }
}
</style>
