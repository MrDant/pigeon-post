<template>
  <header class="mx-auto flex max-w-6xl flex-wrap items-center justify-between gap-4 px-6 py-6">
    <NuxtLink to="/" class="serif flex items-center gap-2 text-2xl text-[var(--ink)] no-underline">
      <img src="/logo.svg" alt="" width="40" height="40" class="h-10 w-10" />
      <span>Pigeon<em class="text-[var(--stamp)]">Express</em></span>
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
