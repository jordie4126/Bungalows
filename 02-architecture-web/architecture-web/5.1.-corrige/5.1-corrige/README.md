# Exercice 5.1 : corrigé

Remplacer le couple `:actif` / `@choisir` par un `v-model`.

## Lancer le projet

```bash
npm install
npm run dev
```

## Fichiers

- `src/App.vue` : le parent, qui ne contient plus que `v-model="filtre"`.
- `src/components/FiltreNiveaux.vue` : solution A, avec `defineModel()` (Vue 3.4+).
- `src/components/FiltreNiveaux.explicite.vue` : solution B, avec `modelValue` et `update:modelValue`.

## Équivalence

```vue
<FiltreNiveaux v-model="filtre" />
<!-- équivaut à -->
<FiltreNiveaux :modelValue="filtre" @update:modelValue="filtre = $event" />
```

## Vérification

1. Au chargement, le bouton L1 est actif.
2. Un clic sur L3 met `filtre` à `'L3'` dans le parent.
3. Le parent ne contient plus ni `:actif` ni `@choisir`.
