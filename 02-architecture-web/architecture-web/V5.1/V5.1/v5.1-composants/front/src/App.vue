<!--
  V5.1 — App.vue ne contient plus que l'état et l'assemblage des composants.
  Les morceaux d'interface sont dans src/components/.
-->
<script setup>
import { ref, computed, onMounted } from 'vue'
import FiltreNiveaux from './components/FiltreNiveaux.vue'
import ListeFormations from './components/ListeFormations.vue'

 const formations = ref([])
const chargement = ref(true)
const erreur     = ref('')
const filtre     = ref('Tous')
const niveaux    = ['Tous', 'L1', 'L2', 'L3']

const formationsFiltrees = computed(() =>
  filtre.value === 'Tous'
    ? formations.value
    : formations.value.filter(f => f.niveau === filtre.value)
)

onMounted(async () => {
  try {
    // Le fetch est encore ici, avec l'URL écrite en dur : ce sera le sujet de la V5.2
    const reponse = await fetch('/api/formations')
    if (!reponse.ok) throw new Error('HTTP ' + reponse.status)
    formations.value = await reponse.json()
  } catch (e) {
    erreur.value = 'Erreur de chargement : ' + e.message
  } finally {
    chargement.value = false
  }
})
</script>

<template>
  <header>
    <h1>Nos formations</h1>
    <p>V5.1 — composants mono-fichier (.vue), props et événements</p>
  </header>

  <!-- :actif  → une prop qui descend ;  @choisir → un événement qui remonte -->
  <FiltreNiveaux :niveaux="niveaux" :actif="filtre" @choisir="filtre = $event" />

  <p v-if="erreur" class="message">{{ erreur }}</p>
  <p v-else-if="chargement" class="message">Chargement…</p>
  <ListeFormations v-else :formations="formationsFiltrees" />
</template>
