<script setup>
import FormationCard from './FormationCard.vue'

defineProps({
  formations: { type: Array, required: true }
})
</script>

<template>
  <main class="liste">
    <FormationCard v-for="f in formations" :key="f.id" :formation="f" />
  </main>
  <p v-if="formations.length === 0" class="message">Aucune formation pour ce niveau.</p>
</template>
