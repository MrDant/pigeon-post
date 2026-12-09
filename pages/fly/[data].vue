<template>
  <div class="flex min-h-screen flex-col">
    <AppHeader />
    <main class="mx-auto w-full max-w-3xl flex-1 px-6 pb-16 pt-4">
      <div v-if="!data" class="letter rounded-md bg-[var(--card)] p-8 text-center">
        <h1 class="serif text-4xl">Ce pigeon s'est perdu…</h1>
        <p class="mt-3 text-[var(--muted)]">Le lien est incomplet. Demandez à l'expéditeur de vous le renvoyer en entier.</p>
        <NuxtLink to="/" class="mt-6 inline-block font-semibold text-[var(--stamp)] underline">Envoyer mon propre pigeon →</NuxtLink>
      </div>

      <div v-else class="letter rounded-md bg-[var(--card)] p-6 sm:p-10">
        <p class="text-center text-xs font-semibold uppercase tracking-[0.22em] text-[var(--stamp)]">
          {{ data.from ? data.from + " vous écrit" : "Courrier par pigeon voyageur" }}
        </p>
        <h1 class="serif mt-3 text-center text-4xl sm:text-5xl">
          <template v-if="arrived">Le pigeon est arrivé{{ data.to ? ", " + data.to : "" }} !</template>
          <template v-else>Un pigeon vole vers {{ data.to || "vous" }}</template>
        </h1>

        <PigeonFlight :progress="progress" />

        <Message v-if="arrived" :from="data.from">{{ data.message }}</Message>
        <div v-else class="text-center">
          <p class="text-[var(--muted)]">Il atterrira dans</p>
          <p class="serif mt-1 text-5xl tabular-nums">{{ remaining }}</p>
          <p class="mt-3 text-sm text-[var(--muted)]">Gardez cette page ouverte ou revenez plus tard : la lettre s'ouvrira à l'arrivée.</p>
        </div>
      </div>

      <p class="mt-8 text-center">
        <NuxtLink to="/" class="font-semibold text-[var(--stamp)] underline">Envoyer un pigeon à mon tour →</NuxtLink>
      </p>
    </main>
    <AppFooter />
  </div>
</template>

<script setup>
const route = useRoute();

// Links made before the redesign have only start, end and message.
const data = computed(() => {
  try {
    const v = decompress(route.params.data);
    return { ...v, start: new Date(v.start), end: new Date(v.end) };
  } catch {
    return null;
  }
});

const now = ref(Date.now());
onMounted(() => {
  const t = setInterval(() => (now.value = Date.now()), 1000);
  onBeforeUnmount(() => clearInterval(t));
});

const arrived = computed(() => data.value && data.value.end <= now.value);
const progress = computed(() => {
  if (!data.value) return 0;
  if (arrived.value) return 100;
  const { start, end } = data.value;
  return Math.max(0, Math.round(((now.value - start) / (end - start)) * 100));
});

const remaining = computed(() => {
  const ms = Math.max(0, data.value.end - now.value);
  const d = Math.floor(ms / 864e5);
  const h = Math.floor(ms / 36e5) % 24;
  const m = Math.floor(ms / 6e4) % 60;
  const s = Math.floor(ms / 1e3) % 60;
  const pad = (n) => String(n).padStart(2, "0");
  return (d ? d + " j " : "") + (d || h ? pad(h) + " h " : "") + pad(m) + " min " + pad(s) + " s";
});

// The message is private: keep these pages out of search engines.
useSeo({
  title: "Un pigeon voyageur vous apporte un message – PigeonExpress",
  description: "Quelqu'un vous a envoyé un message par pigeon voyageur. Suivez son vol et ouvrez la lettre à l'arrivée.",
  path: "/",
  index: false,
});
</script>

<style scoped>
.letter {
  box-shadow: 0 2px 0 #e0d4bd, 0 30px 60px -30px rgba(30, 42, 68, 0.35);
}
</style>
