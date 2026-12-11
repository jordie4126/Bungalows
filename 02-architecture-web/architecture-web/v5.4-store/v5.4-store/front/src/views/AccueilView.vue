<!--
  V5.4 — La page ne possède plus ses données : elle lit et modifie le store.
  Quand on revient sur cette page, le filtre et la liste sont toujours là.
-->
<script setup>
import { onMounted } from 'vue'
import { useFormationsStore } from '../stores/formations.js'
import FiltreNiveaux from '../components/FiltreNiveaux.vue'
import ListeFormations from '../components/ListeFormations.vue'

const store = useFormationsStore()

onMounted(() => store.charger())   // ne fait rien si la liste est déjà en cache
</script>

<template>
  <FiltreNiveaux :niveaux="store.niveaux" :actif="store.filtre"
                 @choisir="store.filtre = $event" />

  <div v-if="store.erreur" class="message">
    <p>{{ store.erreur }}</p>
    <button @click="store.charger(true)">Réessayer</button>
  </div>
  <p v-else-if="store.chargement" class="message">Chargement…</p>
  <ListeFormations v-else :formations="store.formationsFiltrees" />
</template>
