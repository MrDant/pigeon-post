<!-- The route from home to the pin, with the pigeon at `progress` % of the way. -->
<template>
  <div class="relative flex items-center gap-4 pb-6 pt-28 text-2xl text-[var(--ink)]">
    <UIcon name="i-akar-icons-home-alt1" />
    <div class="relative flex-1 border-b-[3px] border-dotted border-[var(--ink)]">
      <div
        class="absolute top-1/2 w-16 -translate-x-1/2 -translate-y-full transition-[left] duration-1000 sm:w-20"
        :class="{ landed: progress >= 100 }"
        :style="{ left: Math.min(progress, 100) + '%' }"
      >
        <img src="/pigeon.png" alt="Pigeon voyageur" class="w-full" />
        <img v-if="christmas" src="/christmass-hat.png" alt="" class="absolute left-[60%] top-[6%] w-8" />
      </div>
    </div>
    <UIcon name="i-akar-icons-location" class="text-[var(--stamp)]" />
  </div>
</template>

<script setup>
defineProps({ progress: { type: Number, default: 0 } });

// Hat from 1 to 25 December.
const now = new Date();
const christmas = now.getMonth() === 11 && now.getDate() <= 25;
</script>

<style scoped>
.landed {
  animation: land 0.9s ease-out;
}
@keyframes land {
  0% { transform: translate(-50%, -160%) rotate(-8deg); }
  70% { transform: translate(-50%, -95%) rotate(3deg); }
  100% { transform: translate(-50%, -100%); }
}
</style>
