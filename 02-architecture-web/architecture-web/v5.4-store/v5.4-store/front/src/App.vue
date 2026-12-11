<!--
  V5.3 — App.vue devient le « cadre » de l'application :
  un en-tête commun, et <RouterView> qui affiche la vue correspondant à l'URL.
-->
<template>
  <header>
    <h1><RouterLink to="/">Nos formations</RouterLink></h1>
    <p>V5.4 — état partagé avec Pinia</p>
  </header>

  <RouterView />
</template>
