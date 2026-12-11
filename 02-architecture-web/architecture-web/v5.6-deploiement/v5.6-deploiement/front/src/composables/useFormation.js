// Le composable garde l'état LOCAL de la page détail (chargement, 404…),
// mais délègue la donnée au store, qui sait utiliser son cache.
import { ref, watch, toValue } from 'vue'
import { useFormationsStore } from '../stores/formations.js'

export function useFormation(id) {
  const store = useFormationsStore()

  const formation   = ref(null)
  const chargement  = ref(true)
  const erreur      = ref('')
  const introuvable = ref(false)

  async function charger() {
    chargement.value = true
    erreur.value = ''
    introuvable.value = false
    try {
      formation.value = await store.trouver(toValue(id))
    } catch (e) {
      if (e.status === 404) introuvable.value = true
      else erreur.value = 'Erreur de chargement : ' + e.message
    } finally {
      chargement.value = false
    }
  }

  watch(() => toValue(id), charger, { immediate: true })

  return { formation, chargement, erreur, introuvable }
}
