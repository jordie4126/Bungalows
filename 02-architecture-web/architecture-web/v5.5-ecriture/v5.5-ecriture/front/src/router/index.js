// Le routeur associe une URL à une vue (un composant « page »).
import { createRouter, createWebHistory } from 'vue-router'
import AccueilView from '../views/AccueilView.vue'
import FormationDetailView from '../views/FormationDetailView.vue'
import NouvelleFormationView from '../views/NouvelleFormationView.vue'
import NotFoundView from '../views/NotFoundView.vue'

const routes = [
  { path: '/', name: 'accueil', component: AccueilView },

  // Route fixe : déclarée avant /formations/:id par lisibilité
  // (le routeur donne de toute façon la priorité aux segments fixes)
  { path: '/formations/nouvelle', name: 'nouvelle', component: NouvelleFormationView },

  // :id est un paramètre ; props: true le passe au composant comme une prop
  { path: '/formations/:id', name: 'formation', component: FormationDetailView, props: true },

  // Toute autre URL → page 404 (à mettre en dernier)
  { path: '/:pathMatch(.*)*', name: 'introuvable', component: NotFoundView }
]

export default createRouter({
  // Mode « history » : de vraies URL (/formations/3), sans # dans l'adresse
  history: createWebHistory(),
  routes
})
