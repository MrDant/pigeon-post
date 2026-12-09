<template>
  <div>
    <AppHeader />

    <section class="mx-auto flex max-w-6xl flex-wrap items-center gap-12 px-6 pb-12 pt-6">
      <div class="min-w-0 flex-[1_1_480px]">
        <p class="mb-4 text-xs font-semibold uppercase tracking-[0.22em] text-[var(--stamp)]">Gratuit · sans inscription</p>
        <h1 class="serif text-5xl leading-[1.02] sm:text-7xl">
          Envoyez un message par <em class="text-[var(--stamp)]">pigeon voyageur.</em>
        </h1>
        <p class="mt-6 max-w-lg text-lg leading-relaxed text-[var(--muted)]">
          Écrivez votre message, choisissez l'heure d'arrivée, partagez le lien. Votre destinataire voit le pigeon voler vers
          lui et ne lit la lettre qu'à l'atterrissage.
        </p>
        <div class="hidden max-w-lg sm:block" aria-hidden="true">
          <PigeonFlight :progress="62" />
        </div>
      </div>
      <div id="lettre" class="min-w-0 flex-[0_1_460px]">
        <Formulaire />
      </div>
    </section>

    <section id="idees" class="mx-auto max-w-6xl px-6 py-8">
      <h2 class="serif mb-5 text-4xl">Une idée de message ?</h2>
      <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <a v-for="i in ideas" :key="i.title" href="#lettre" class="card rounded-2xl bg-[var(--card)] p-5 no-underline">
          <strong class="block text-lg text-[var(--ink)]">{{ i.title }}</strong>
          <span class="mt-1 block text-sm text-[var(--muted)]">{{ i.text }}</span>
        </a>
      </div>
    </section>

    <section id="comment" class="mx-auto grid max-w-6xl gap-8 px-6 py-12 sm:grid-cols-3">
      <div v-for="(s, n) in steps" :key="s.title">
        <p class="serif text-5xl text-[var(--stamp)]">{{ n + 1 }}</p>
        <h3 class="mt-1 text-lg font-semibold">{{ s.title }}</h3>
        <p class="mt-1 leading-relaxed text-[var(--muted)]">{{ s.text }}</p>
      </div>
    </section>

    <section class="mx-auto max-w-3xl px-6 pb-16 pt-4">
      <h2 class="serif mb-4 text-3xl">Le pigeon voyageur, version 2.0</h2>
      <p class="leading-relaxed text-[var(--muted)]">
        Pendant des siècles, le pigeon voyageur a porté des messages là où rien d'autre ne passait : grâce à son sens de
        l'orientation, il retrouve son pigeonnier à des centaines de kilomètres. PigeonExpress garde ce qui faisait son charme,
        l'attente et la surprise à l'arrivée, et le met dans un simple lien.
      </p>
      <NuxtLink to="/histoire-du-pigeon-voyageur" class="mt-4 inline-block font-semibold text-[var(--stamp)] underline">
        Lire l'histoire du pigeon voyageur →
      </NuxtLink>
    </section>

    <AppFooter />
  </div>
</template>

<script setup>
const ideas = [
  { title: "Anniversaire", text: "Le pigeon atterrit à minuit pile." },
  { title: "Déclaration", text: "Faites durer le suspense toute la journée." },
  { title: "Grande nouvelle", text: "Bébé, mariage, déménagement…" },
  { title: "Noël", text: "Avec son bonnet, le 24 au soir." },
];
const steps = [
  { title: "Écrivez", text: "Votre message voyage dans le lien lui-même : rien n'est stocké sur nos serveurs." },
  { title: "Partagez le lien", text: "Par SMS, WhatsApp ou e-mail, comme une carte postale." },
  { title: "Le pigeon vole", text: "Votre destinataire suit le vol en direct et ouvre la lettre à l'arrivée." },
];

useSeo({
  title: "Envoyer un message par pigeon voyageur – PigeonExpress",
  description:
    "Envoyez un message par pigeon voyageur : écrivez, choisissez l'heure d'arrivée et partagez le lien. Gratuit et sans inscription.",
  path: "/",
});
</script>

<style scoped>
.card {
  box-shadow: 0 1px 0 #e0d4bd;
  transition: transform 0.2s;
}
.card:hover {
  transform: translateY(-2px);
}
</style>
