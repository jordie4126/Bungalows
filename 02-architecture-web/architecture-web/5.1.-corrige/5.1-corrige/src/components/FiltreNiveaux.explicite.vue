<script setup>
// Solution B : version explicite (compatible toutes versions de Vue 3)
// Pour l'utiliser, importer ce fichier dans App.vue à la place de FiltreNiveaux.vue.
defineProps(['modelValue'])
const emit = defineEmits(['update:modelValue'])
const niveaux = ['L1', 'L2', 'L3']
</script>

<template>
  <div class="filtre">
    <button
      v-for="n in niveaux"
      :key="n"
      :class="{ on: n === modelValue }"
      @click="emit('update:modelValue', n)"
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
