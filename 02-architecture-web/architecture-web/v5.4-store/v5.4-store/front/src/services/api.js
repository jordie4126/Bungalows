// Couche service : le SEUL fichier qui sait comment parler à l'API.
// Les composants appellent des fonctions (getFormations…), pas des URL.

const BASE = import.meta.env.VITE_API_URL ?? '/api'

// Erreur enrichie du code HTTP, pour que l'interface puisse réagir (404, 500…)
export class ApiError extends Error {
  constructor(status, message) {
    super(message)
    this.status = status
  }
}

async function requete(chemin, options = {}) {
  const reponse = await fetch(BASE + chemin, {
    headers: { 'Content-Type': 'application/json' },
    ...options
  })

  if (!reponse.ok) {
    // L'API renvoie { "erreur": "..." } : on récupère le message s'il existe
    const corps = await reponse.json().catch(() => ({}))
    throw new ApiError(reponse.status, corps.erreur ?? 'HTTP ' + reponse.status)
  }
  return reponse.status === 204 ? null : reponse.json()
}

export function getFormations() {
  return requete('/formations')
}

export function getFormation(id) {
  return requete('/formations/' + id)
}
