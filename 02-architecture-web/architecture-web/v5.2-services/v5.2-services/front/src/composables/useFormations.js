// Un composable est une fonction qui regroupe de l'état réactif
// et la logique qui va avec, réutilisable dans n'importe quel composant.
// Convention : son nom commence par « use ».
import { ref, onMounted } from 'vue'
import { getFormations } from '../services/api.js'

export function useFormations() {
  const formations = ref([])
  const chargement = ref(true)
  const erreur     = ref('')

  async function charger() {
    chargement.value = true
    erreur.value = ''
    try {
      formations.value = await getFormations()
    } catch (e) {
      erreur.value = 'Erreur de chargement : ' + e.message
    } finally {
      chargement.value = false
    }
  }

  onMounted(charger)

  return { formations, chargement, erreur, recharger: charger }
}
