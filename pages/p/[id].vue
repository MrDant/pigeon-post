<!-- Short link: fetch the encrypted letter from the API, then show the usual flight page. -->
<template>
  <div class="flex min-h-screen flex-col">
    <AppHeader />
    <main class="mx-auto w-full max-w-3xl flex-1 px-6 pb-16 pt-4 text-center">
      <p v-if="!lost" class="serif mt-16 text-3xl">Le pigeon arrive…</p>
      <div v-else class="mt-8 rounded-md bg-[var(--card)] p-8">
        <h1 class="serif text-4xl">Ce pigeon s'est perdu…</h1>
        <p class="mt-3 text-[var(--muted)]">Ce lien n'existe pas ou plus. Demandez à l'expéditeur de vous le renvoyer.</p>
        <NuxtLink to="/" class="mt-6 inline-block font-semibold text-[var(--stamp)] underline">Envoyer mon propre pigeon →</NuxtLink>
      </div>
    </main>
    <AppFooter />
  </div>
</template>

<script setup>
const route = useRoute();
const api = useRuntimeConfig().public.apiBase;
const lost = ref(false);

useSeo({
  title: "Un pigeon voyageur vous apporte un message – PigeonExpress",
  description: "Quelqu'un vous a envoyé un message par pigeon voyageur. Suivez son vol et ouvrez la lettre à l'arrivée.",
  path: "/",
  index: false,
});

onMounted(async () => {
  try {
    if (!api) throw new Error("no API");
    const { payload } = await $fetch(`${api}/pigeon.php`, { query: { id: route.params.id } });
    if (!payload) throw new Error("no payload");
    await navigateTo(`/fly/${payload}`, { replace: true });
  } catch {
    lost.value = true;
  }
});
</script>
