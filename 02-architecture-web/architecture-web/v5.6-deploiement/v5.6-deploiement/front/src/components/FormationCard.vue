<script setup>
defineProps({
  formation: { type: Object, required: true }
})
</script>

<template>
  <article class="card">
    <h2>{{ formation.titre }}</h2>
    <p>{{ formation.description }}</p>
    <span class="badge">{{ formation.niveau }}</span>
    <!-- RouterLink change l'URL SANS recharger la page -->
    <RouterLink :to="{ name: 'formation', params: { id: formation.id } }" class="lien">
      Voir le détail →
    </RouterLink>
  </article>
</template>
