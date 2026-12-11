<script setup>
// Solution A : defineModel() (Vue 3.4+)
// Génère automatiquement la prop `modelValue` et l'événement `update:modelValue`.
const modele = defineModel({ default: 'L1' })
const niveaux = ['L1', 'L2', 'L3']
</script>

<template>
  <div class="filtre">
    <button
      v-for="n in niveaux"
      :key="n"
      :class="{ on: n === modele }"
      @click="modele = n"
    >
      {{ n }}
    </button>
  </div>
</template>

<style scoped>
.filtre { display: flex; gap: 0.5rem; margin: 1rem 0; }
button { padding: 0.4rem 1rem; border: 1px solid #222e76; background: white; cursor: pointer; }
.on { background: #222e76; color: white; }
</style>
