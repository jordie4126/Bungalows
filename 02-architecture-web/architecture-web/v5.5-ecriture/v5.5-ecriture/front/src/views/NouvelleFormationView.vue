<script setup>
import { ref } from 'vue'
import { useRouter } from 'vue-router'
import { useFormationsStore } from '../stores/formations.js'
import FormationForm from '../components/FormationForm.vue'

const store  = useFormationsStore()
const router = useRouter()

const envoi          = ref(false)
const erreursServeur = ref({})
const erreurGlobale  = ref('')

async function creer(donnees) {
  envoi.value = true
  erreursServeur.value = {}
  erreurGlobale.value = ''
  try {
    const creee = await store.ajouter(donnees)
    // Succès (201) : on navigue vers la page de la formation créée
    router.push({ name: 'formation', params: { id: creee.id } })
  } catch (e) {
    if (e.status === 400) erreursServeur.value = e.details ?? {}   // le serveur a le dernier mot
    erreurGlobale.value = e.message
  } finally {
    envoi.value = false
  }
}
</script>

<template>
  <section class="detail">
    <RouterLink to="/" class="retour">← Toutes les formations</RouterLink>
    <h2>Nouvelle formation</h2>
    <p v-if="erreurGlobale" class="alerte">{{ erreurGlobale }}</p>
    <FormationForm :erreurs-serveur="erreursServeur" :envoi="envoi" @valider="creer" />
  </section>
</template>
