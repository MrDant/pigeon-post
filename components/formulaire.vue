<!-- The letter: write, pick when the pigeon lands, then share the link. -->
<template>
  <div class="letter relative flex flex-col gap-3 rounded-md bg-[var(--card)] p-6 sm:p-8">
    <div class="stamp" aria-hidden="true">
      <img src="/pigeon.png" alt="" />
    </div>

    <form v-if="!link" class="flex flex-col gap-3" @submit.prevent="send">
      <p class="serif mb-1 text-3xl">Votre lettre</p>

      <div class="grid gap-3 sm:grid-cols-2">
        <label class="field">
          <span>De la part de</span>
          <input v-model.trim="form.from" placeholder="Votre prénom" maxlength="40" />
        </label>
        <label class="field">
          <span>Pour</span>
          <input v-model.trim="form.to" placeholder="Son prénom" maxlength="40" />
        </label>
      </div>

      <label class="field">
        <span>Message</span>
        <textarea
          v-model="form.message"
          rows="4"
          required
          maxlength="1000"
          class="serif text-lg"
          placeholder="Joyeux anniversaire ! Rendez-vous ce soir à 20 h…"
        />
      </label>

      <fieldset class="flex flex-col gap-2">
        <legend class="mb-2 text-sm font-semibold text-[var(--muted)]">Arrivée du pigeon</legend>
        <div class="flex flex-wrap gap-2">
          <button
            v-for="p in presets"
            :key="p.label"
            type="button"
            class="chip"
            :aria-pressed="choice === p.label"
            @click="pick(p)"
          >
            {{ p.label }}
          </button>
        </div>
        <input
          v-if="choice === CUSTOM"
          v-model="form.end"
          type="datetime-local"
          :min="toInput(new Date())"
          required
          aria-label="Date et heure d'arrivée"
          class="field-input"
        />
        <p v-if="form.end" class="text-sm text-[var(--muted)]">Atterrissage le {{ landing }}</p>
      </fieldset>

      <label v-if="api" class="field">
        <span>Prévenir {{ form.to || "le destinataire" }} par e-mail à l'arrivée (facultatif)</span>
        <input v-model.trim="form.email" type="email" placeholder="son@adresse.fr" maxlength="190" />
      </label>

      <p v-if="error" class="text-sm font-medium text-[var(--stamp)]" role="alert">{{ error }}</p>

      <button type="submit" :disabled="sending" class="mt-2 rounded-xl bg-[var(--stamp)] px-6 py-4 text-lg font-semibold text-white hover:brightness-110">
        {{ sending ? "Décollage…" : "Faire décoller le pigeon" }}
      </button>
    </form>

    <div v-else class="flex flex-col gap-4">
      <p class="serif text-3xl">Votre pigeon a décollé !</p>
      <p v-if="error" class="text-sm font-medium text-[var(--stamp)]" role="alert">{{ error }}</p>
      <p class="text-[var(--muted)]">
        Envoyez ce lien {{ form.to ? "à " + form.to : "à votre destinataire" }}. La lettre s'ouvrira le {{ landing }}.
      </p>
      <input :value="link" readonly aria-label="Lien à partager" class="field-input text-sm" @focus="$event.target.select()" />
      <div class="flex flex-wrap gap-2">
        <button type="button" class="rounded-xl bg-[var(--ink)] px-5 py-3 font-semibold text-white" @click="copy">
          {{ copied ? "Lien copié ✓" : "Copier le lien" }}
        </button>
        <button v-if="canShare" type="button" class="rounded-xl bg-[var(--stamp)] px-5 py-3 font-semibold text-white" @click="share">
          Partager
        </button>
      </div>
      <button type="button" class="self-start text-sm text-[var(--muted)] underline" @click="reset">Écrire une autre lettre</button>
    </div>
  </div>
</template>

<script setup>
import { reactive, ref, computed, onMounted } from "vue";

const CUSTOM = "Date précise…";
const at = (days, hour) => {
  const d = new Date();
  d.setDate(d.getDate() + days);
  d.setHours(hour, 0, 0, 0);
  return d;
};
const presets = [
  { label: "Dans 1 h", date: () => new Date(Date.now() + 3600e3) },
  { label: "Ce soir", date: () => (new Date().getHours() < 20 ? at(0, 20) : at(1, 20)) },
  { label: "Demain matin", date: () => at(1, 8) },
  { label: CUSTOM },
];

// <input type="datetime-local"> wants local "YYYY-MM-DDTHH:mm".
const toInput = (d) => new Date(d.getTime() - d.getTimezoneOffset() * 60e3).toISOString().slice(0, 16);

const api = useRuntimeConfig().public.apiBase;
const form = reactive({ from: "", to: "", message: "", end: "", email: "" });
const sending = ref(false);
const choice = ref("");
const error = ref("");
const link = ref("");
const copied = ref(false);
const canShare = ref(false);
onMounted(() => (canShare.value = !!navigator.share));

const landing = computed(() =>
  form.end
    ? new Date(form.end).toLocaleString("fr-FR", { weekday: "long", day: "numeric", month: "long", hour: "2-digit", minute: "2-digit" })
    : ""
);

function pick(p) {
  choice.value = p.label;
  form.end = p.date ? toInput(p.date()) : "";
}

async function send() {
  error.value = "";
  if (!form.message.trim()) return (error.value = "Écrivez d'abord votre message.");
  if (!form.end || new Date(form.end) <= new Date()) return (error.value = "Choisissez une arrivée dans le futur.");
  const end = new Date(form.end);
  const payload = compress({ start: new Date(), end, message: form.message, from: form.from, to: form.to });
  link.value = `${location.origin}/fly/${payload}`; // long link: works even without the API
  if (!api) return;

  sending.value = true;
  try {
    const { id } = await $fetch(`${api}/pigeon.php`, {
      method: "POST",
      body: { payload, arrive_at: end.toISOString(), notify_email: form.email },
    });
    link.value = `${location.origin}/p/${id}`;
  } catch {
    // API down: keep the long link; only the e-mail notice is lost.
    if (form.email) error.value = "Le lien court n'a pas pu être créé : voici le lien complet, sans notification par e-mail.";
  } finally {
    sending.value = false;
  }
}

async function copy() {
  await navigator.clipboard.writeText(link.value);
  copied.value = true;
}

function share() {
  const who = form.from || "Quelqu'un";
  navigator.share({ title: "PigeonExpress", text: `${who} vous a envoyé un pigeon voyageur 🕊️`, url: link.value }).catch(() => {});
}

function reset() {
  Object.assign(form, { message: "", end: "", email: "" });
  error.value = "";
  choice.value = "";
  link.value = "";
  copied.value = false;
}
</script>

<style scoped>
.letter {
  box-shadow: 0 2px 0 #e0d4bd, 0 30px 60px -30px rgba(30, 42, 68, 0.35);
}
.stamp {
  position: absolute;
  top: 1.1rem;
  right: 1.1rem;
  width: 3.6rem;
  height: 4.3rem;
  padding: 0.3rem;
  border: 2px dashed var(--stamp);
  border-radius: 4px;
  transform: rotate(6deg);
}
.stamp img {
  width: 100%;
  height: 100%;
  object-fit: contain;
}
.field {
  display: flex;
  flex-direction: column;
  gap: 0.35rem;
}
.field > span {
  font-size: 0.85rem;
  font-weight: 600;
  color: var(--muted);
}
.field input,
.field textarea,
.field-input {
  width: 100%;
  padding: 0.75rem 0.9rem;
  border: 1px solid var(--line);
  border-radius: 10px;
  background: #fff;
  color: var(--ink);
  resize: vertical;
}
.chip {
  padding: 0.6rem 0.9rem;
  border: 1px solid var(--line);
  border-radius: 99px;
  background: #fff;
  font-size: 0.9rem;
}
.chip[aria-pressed="true"] {
  border-color: var(--ink);
  background: var(--ink);
  color: #fff;
}
</style>
