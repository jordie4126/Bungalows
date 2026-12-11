<!--
  Composant d'affichage pur : il reçoit une formation et l'affiche.
  Il ne sait pas d'où viennent les données.
-->
<script setup>
// props : les données qui DESCENDENT du parent vers ce composant
defineProps({
  formation: { type: Object, required: true }
})
</script>

<template>
  <article class="card">
    <h2>{{ formation.titre }}</h2>
    <p>{{ formation.description }}</p>
    <span class="badge">{{ formation.niveau }}</span>
  </article>
</template>
