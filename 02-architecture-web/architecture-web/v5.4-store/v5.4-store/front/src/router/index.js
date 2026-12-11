// Le routeur associe une URL à une vue (un composant « page »).
import { createRouter, createWebHistory } from 'vue-router'
import AccueilView from '../views/AccueilView.vue'
import FormationDetailView from '../views/FormationDetailView.vue'
import NotFoundView from '../views/NotFoundView.vue'

const routes = [
  { path: '/', name: 'accueil', component: AccueilView },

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
