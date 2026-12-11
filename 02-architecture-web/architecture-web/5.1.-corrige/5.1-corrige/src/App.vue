<script setup>
import { ref } from 'vue'
import FiltreNiveaux from './components/FiltreNiveaux.vue'

const filtre = ref('L1')
</script>

<template>
  <h1>Exercice 5.1 : v-model</h1>

  <!-- AVANT : <FiltreNiveaux :actif="filtre" @choisir="filtre = $event" /> -->
  <!-- APRÈS : -->
  <FiltreNiveaux v-model="filtre" />

  <p>Niveau sélectionné : <strong>{{ filtre }}</strong></p>
</template>
