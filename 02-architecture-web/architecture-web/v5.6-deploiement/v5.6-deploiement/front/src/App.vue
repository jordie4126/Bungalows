<template>
  <header class="entete">
    <div>
      <h1><RouterLink to="/">Nos formations</RouterLink></h1>
      <p>V5.6 — build : un seul serveur en production</p>
    </div>
    <RouterLink :to="{ name: 'nouvelle' }" class="ajouter">+ Ajouter</RouterLink>
  </header>

  <RouterView />
</template>
