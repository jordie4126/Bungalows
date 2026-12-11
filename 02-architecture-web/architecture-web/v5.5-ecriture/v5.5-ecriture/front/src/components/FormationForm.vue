<!--
  Formulaire réutilisable (création aujourd'hui, modification demain).
  Il valide côté client, puis REMONTE les données au parent avec « valider ».
  Il ne sait pas qu'il existe une API.
-->
<script setup>
import { reactive, ref, computed } from 'vue'

const props = defineProps({
  erreursServeur: { type: Object, default: () => ({}) },  // erreurs 400 renvoyées par l'API
  envoi:          { type: Boolean, default: false }       // requête en cours ?
})
const emit = defineEmits(['valider'])

// v-model relie chaque champ à une propriété de cet objet, dans les deux sens
const formation = reactive({ titre: '', description: '', niveau: 'L1' })
const soumis = ref(false)

// Validation client : immédiate, pour le confort de l'utilisateur
const erreursClient = computed(() => {
  const e = {}
  if (!formation.titre.trim())       e.titre = 'Le titre est obligatoire.'
  if (!formation.description.trim()) e.description = 'La description est obligatoire.'
  return e
})

// On affiche d'abord les erreurs client ; sinon celles du serveur
function erreur(champ) {
  if (soumis.value && erreursClient.value[champ]) return erreursClient.value[champ]
  return props.erreursServeur[champ] ?? ''
}

function envoyer() {
  soumis.value = true
  if (Object.keys(erreursClient.value).length > 0) return
  emit('valider', { ...formation })   // une copie, pas l'objet réactif lui-même
}
</script>

<template>
  <!-- .prevent : empêche le rechargement de la page par le navigateur -->
  <form class="formulaire" @submit.prevent="envoyer" novalidate>
    <label>
      Titre
      <input v-model="formation.titre" type="text">
      <small v-if="erreur('titre')">{{ erreur('titre') }}</small>
    </label>

    <label>
      Description
      <textarea v-model="formation.description" rows="3"></textarea>
      <small v-if="erreur('description')">{{ erreur('description') }}</small>
    </label>

    <label>
      Niveau
      <select v-model="formation.niveau">
        <option>L1</option><option>L2</option><option>L3</option>
      </select>
      <small v-if="erreur('niveau')">{{ erreur('niveau') }}</small>
    </label>

    <button type="submit" :disabled="envoi">
      {{ envoi ? 'Enregistrement…' : 'Enregistrer' }}
    </button>
  </form>
</template>
