<script setup>
import { useRouter } from 'vue-router'
import { useFormation } from '../composables/useFormation.js'
import { useFormationsStore } from '../stores/formations.js'

// Reçu du routeur grâce à « props: true » (toujours une chaîne : '3')
const props = defineProps({ id: { type: String, required: true } })

// On passe une fonction, pour que le composable suive les changements d'id
const { formation, chargement, erreur, introuvable } = useFormation(() => props.id)

const store  = useFormationsStore()
const router = useRouter()

async function supprimer() {
  if (!confirm(`Supprimer « ${formation.value.titre} » ?`)) return
  try {
    await store.supprimer(props.id)   // DELETE → 204
    router.push('/')
  } catch (e) {
    erreur.value = 'Suppression impossible : ' + e.message
  }
}
</script>

<template>
  <section class="detail">
    <RouterLink to="/" class="retour">← Toutes les formations</RouterLink>

    <p v-if="chargement" class="message">Chargement…</p>
    <p v-else-if="introuvable" class="message">La formation n° {{ id }} n'existe pas.</p>
    <p v-else-if="erreur" class="message">{{ erreur }}</p>

    <article v-else class="card">
      <span class="badge">{{ formation.niveau }}</span>
      <h2>{{ formation.titre }}</h2>
      <p>{{ formation.description }}</p>
      <p class="meta">Identifiant : {{ formation.id }} — URL : /formations/{{ formation.id }}</p>
      <button class="danger" @click="supprimer">Supprimer</button>
    </article>
  </section>
</template>
