<!--
  Le filtre ne modifie pas lui-même l'état du parent :
  il REMONTE un événement « choisir », et c'est le parent qui décide.
-->
<script setup>
defineProps({
  niveaux: { type: Array, required: true },
  actif:   { type: String, required: true }
})

// emits : les événements qui REMONTENT vers le parent
const emit = defineEmits(['choisir'])
</script>

<template>
  <nav class="filtres">
    <button v-for="n in niveaux" :key="n"
            :class="{ actif: n === actif }"
            @click="emit('choisir', n)">{{ n }}</button>
  </nav>
</template>

<!-- scoped : ce style ne s'applique qu'à ce composant -->
<style scoped>
.filtres button:hover { text-decoration: underline; }
</style>
