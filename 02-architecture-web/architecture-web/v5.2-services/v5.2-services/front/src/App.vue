<!--
  V5.2 — App.vue ne sait plus qu'il existe une API :
  il utilise le composable useFormations(), qui utilise le service api.js.
-->
<script setup>
import { ref, computed } from 'vue'
import { useFormations } from './composables/useFormations.js'
import FiltreNiveaux from './components/FiltreNiveaux.vue'
import ListeFormations from './components/ListeFormations.vue'

const { formations, chargement, erreur, recharger } = useFormations()

const filtre  = ref('Tous')
const niveaux = ['Tous', 'L1', 'L2', 'L3']

const formationsFiltrees = computed(() =>
  filtre.value === 'Tous'
    ? formations.value
    : formations.value.filter(f => f.niveau === filtre.value)
)
</script>

<template>
  <header>
    <h1>Nos formations</h1>
    <p>V5.2 — service API, variable d'environnement et composable</p>
  </header>

  <FiltreNiveaux :niveaux="niveaux" :actif="filtre" @choisir="filtre = $event" />

  <div v-if="erreur" class="message">
    <p>{{ erreur }}</p>
    <button @click="recharger">Réessayer</button>
  </div>
  <p v-else-if="chargement" class="message">Chargement…</p>
  <ListeFormations v-else :formations="formationsFiltrees" />
</template>
