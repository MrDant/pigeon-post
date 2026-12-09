<template>
  <header class="mx-auto flex max-w-6xl flex-wrap items-center justify-between gap-4 px-6 py-6">
    <NuxtLink to="/" class="serif flex items-center gap-2 text-2xl text-[var(--ink)] no-underline">
      <img src="/pigeon.png" alt="" width="28" height="36" class="h-9 w-auto" />
      PigeonExpress
    </NuxtLink>
    <nav class="flex flex-wrap gap-6 text-sm font-medium">
      <NuxtLink to="/#comment" class="hidden sm:inline text-[var(--muted)] no-underline hover:text-[var(--ink)]">Comment ça marche</NuxtLink>
      <NuxtLink to="/#idees" class="hidden sm:inline text-[var(--muted)] no-underline hover:text-[var(--ink)]">Idées de messages</NuxtLink>
      <NuxtLink to="/histoire-du-pigeon-voyageur" class="text-[var(--muted)] no-underline hover:text-[var(--ink)]">
        Histoire du pigeon voyageur
      </NuxtLink>
    </nav>
  </header>
</template>
