// Store Pinia : l'état PARTAGÉ par toute l'application.
// Il est créé une seule fois et survit aux changements de page.
import { defineStore } from 'pinia'
import { ref, computed } from 'vue'
import { getFormations, getFormation, creerFormation, supprimerFormation } from '../services/api.js'

export const useFormationsStore = defineStore('formations', () => {
  // --- état (comme ref dans un composant) ---
  const formations = ref([])
  const chargee    = ref(false)     // la liste a-t-elle déjà été chargée ?
  const chargement = ref(false)
  const erreur     = ref('')
  const filtre     = ref('Tous')    // conservé quand on change de page
  const niveaux    = ['Tous', 'L1', 'L2', 'L3']

  // --- getters (comme computed) ---
  const formationsFiltrees = computed(() =>
    filtre.value === 'Tous'
      ? formations.value
      : formations.value.filter(f => f.niveau === filtre.value)
  )

  // --- actions (fonctions qui modifient l'état) ---
  async function charger(forcer = false) {
    if (chargee.value && !forcer) return      // cache : pas de nouvel appel réseau
    chargement.value = true
    erreur.value = ''
    try {
      formations.value = await getFormations()
      chargee.value = true
    } catch (e) {
      erreur.value = 'Erreur de chargement : ' + e.message
    } finally {
      chargement.value = false
    }
  }

  // Cherche d'abord dans le cache, sinon interroge l'API (accès direct par l'URL)
  async function trouver(id) {
    const enCache = formations.value.find(f => f.id === Number(id))
    return enCache ?? await getFormation(id)
  }

  // V5.5 — on écrit d'abord sur le serveur, PUIS on met à jour le cache.
  // Si l'API refuse (400, 404…), l'erreur remonte et le cache reste intact.
  async function ajouter(donnees) {
    const creee = await creerFormation(donnees)   // 201 + la formation avec son id
    formations.value.push(creee)
    return creee
  }

  async function supprimer(id) {
    await supprimerFormation(id)                  // 204
    formations.value = formations.value.filter(f => f.id !== Number(id))
  }

  return { formations, chargement, erreur, filtre, niveaux,
           formationsFiltrees, charger, trouver, ajouter, supprimer }
})
