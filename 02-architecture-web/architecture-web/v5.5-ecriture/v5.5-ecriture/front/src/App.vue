<template>
  <header class="entete">
    <div>
      <h1><RouterLink to="/">Nos formations</RouterLink></h1>
      <p>V5.5 — écriture : formulaire, POST et DELETE</p>
    </div>
    <RouterLink :to="{ name: 'nouvelle' }" class="ajouter">+ Ajouter</RouterLink>
  </header>

  <RouterView />
</template>
