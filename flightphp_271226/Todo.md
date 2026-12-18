# TODO — PHARMACIE (application de gestion)
**Backend :** PHP Flight 
**Base de données :** SQLite
**Frontend :** HTML, CSS, JavaScript natif (XHR) 

**Niveaux :** [N1] socle · [N2] complet · [N3] avancé (optionnel, seulement si N1 et N2 sont stables)

**Correspondance du contexte :**
- Customer = client / patient
- Product = médicament ou produit de parapharmacie
- Category = catégorie de produit (antidouleurs, vitamines, hygiène, bébé…)
- Order = vente / commande
- OrderLine = ligne de commande (produit + quantité + prix)
- User = personnel de la pharmacie, avec rôle

---

## PERSONNE 1 — COMPTES, DROITS ET CLIENTS

### 1. Authentification
- [x] [N1] Créer la page d'inscription.
- [x] [N1] Créer la page de connexion.
- [x] [N1] Valider les formulaires (côté serveur et côté interface).
- [x] [N1] Stocker les mots de passe de façon sécurisée (hachage).
- [x] [N1] Gérer les sessions.
- [x] [N1] Implémenter la déconnexion.
- [x] [N1] Gérer les erreurs d'authentification (sans détail technique).
- [ ] [N3] Réinitialisation du mot de passe par e-mail.
  
### 2. Rôles et autorisation
- [ ] [N1] Rédiger le tableau des droits des 4 rôles (Visiteur, Utilisateur, Gestionnaire, Administrateur).
- [ ] [N1] Vérifier les droits côté serveur sur chaque route.
- [ ] [N1] Protéger les pages réservées selon le rôle.
- [ ] [N1] Masquer dans le menu les actions interdites.
- [ ] [N1] Gérer l'accès refusé (message clair).
- [ ] [N2] Page administrateur : gérer les comptes et les droits.

### 3. Navigation
- [ ] [N1] Créer le menu principal (adapté au rôle).
- [ ] [N1] Prévoir une adresse par écran.
- [ ] [N1] Créer la page introuvable (adresse inexistante).

### 4. Gestion des clients
- [ ] [N1] Créer la liste des clients.
- [ ] [N1] Ajouter pagination, tri, recherche et filtres côté serveur (XHR).
- [ ] [N1] Créer la fiche détaillée d'un client avec ses commandes (éviter le problème N+1).
- [ ] [N1] Gérer l'identifiant inexistant.
- [ ] [N1] Créer le formulaire de création et de modification avec validation.
- [ ] [N1] Éviter le double envoi du formulaire.
- [ ] [N1] Supprimer avec confirmation.
- [ ] [N1] Gérer ce que devient une commande liée à un client supprimé.
- [ ] [N3] Corbeille et restauration des clients (suppression logique).

### 5. Journal des actions
- [ ] [N3] Créer l'entité AuditLog.
- [ ] [N3] Enregistrer les actions importantes (connexion, création, suppression).
- [ ] [N3] Créer la page du journal (réservée à l'administrateur).

### 6. Retour utilisateur (clients et comptes)
- [ ] [N1] Messages de succès et d'erreur.
- [ ] [N1] États de chargement et état vide.
- [ ] [N1] Tester les fonctionnalités de la Personne 1.

---

## PERSONNE 2 — PRODUITS, COMMANDES, TABLEAU DE BORD ET PROFIL

### 1. Catégories et produits
- [ ] [N2] Gérer les catégories (liste, création, modification, suppression).
- [ ] [N2] Créer la liste des produits.
- [ ] [N2] Ajouter pagination, tri, recherche et filtres (catégorie, stock, prix) côté serveur (XHR).
- [ ] [N2] Créer la fiche détaillée d'un produit.
- [ ] [N2] Gérer l'identifiant inexistant.
- [ ] [N2] Créer le formulaire de création et de modification avec validation.
- [ ] [N2] Éviter le double envoi.
- [ ] [N2] Supprimer avec confirmation.
- [ ] [N2] Gérer ce que devient une ligne de commande liée à un produit supprimé.
- [ ] [N2] Gérer le stock et les produits en rupture.

### 2. Commandes
- [ ] [N2] Créer la liste des commandes.
- [ ] [N2] Ajouter pagination, tri, recherche et filtres (statut, date, client).
- [ ] [N2] Créer le formulaire de commande : choisir un client, ajouter des lignes (produit, quantité).
- [ ] [N2] Calculer les sous-totaux et le total.
- [ ] [N2] Vérifier prix et stock côté serveur.
- [ ] [N2] Enregistrer la commande et ses lignes avec une transaction SQL.
- [ ] [N2] Créer la fiche détaillée d'une commande avec ses lignes (éviter le problème N+1).
- [ ] [N2] Gérer les statuts et les commandes annulées.
- [ ] [N2] Supprimer ou annuler avec confirmation.

### 3. Tableau de bord
- [ ] [N2] Choisir les indicateurs clés pour une pharmacie (chiffre d'affaires, nombre de commandes, produits en stock faible, produit le plus vendu).
- [ ] [N2] Écrire les requêtes des indicateurs.
- [ ] [N2] Ajouter un graphique adapté à la donnée.
- [ ] [N2] Limiter l'accès selon le rôle.

### 4. Profil et paramètres
- [ ] [N2] Créer la page de profil.
- [ ] [N2] Modifier les informations personnelles.
- [ ] [N2] Modifier le mot de passe (avec vérification du mot de passe actuel).
- [ ] [N2] Gérer les erreurs de validation.

### 5. Historique et corbeille
- [ ] [N3] Historique des modifications d'un produit ou d'une commande.
- [ ] [N3] Corbeille et restauration des produits et commandes.

### 6. Retour utilisateur (produits et commandes)
- [ ] [N2] Messages de succès et d'erreur.
- [ ] [N2] États de chargement et état vide.
- [ ] [N2] Tester les fonctionnalités de la Personne 2.

---

## TÂCHES COMMUNES — PERSONNE 1 + PERSONNE 2

### 1. Cadrage
- [ ] Choisir et justifier chaque outil, méthode et bibliothèque.
- [ ] Créer le dépôt Git et le README initial.
- [ ] Définir ensemble les contrats API (routes, JSON, codes d'erreur).
- [ ] Créer le fichier des décisions et justifications.
- [ ] Créer la liste des points ouverts ou non résolus.

### 2. Données
- [ ] Définir les attributs, types, clés et contraintes des entités User, Customer, Category, Product, Order, OrderLine (et AuditLog en N3).
- [ ] Dessiner le schéma du modèle de données.
- [ ] Écrire le script SQL du schéma.
- [ ] Préparer le jeu de données de démonstration (comptes des 4 rôles, clients, catégories, produits, commandes).

### 3. Design d'interface
- [ ] [P1] Définir le persona (ex. employé de pharmacie, pharmacien responsable).
- [ ] [P1] Dessiner le parcours utilisateur.
- [ ] [P1] Organiser le menu et la structure de l'information (tri par cartes).
- [ ] [P1] Créer la charte graphique (couleurs, polices, logo).
- [ ] [P1] Définir la grille, l'échelle d'espacement et la hiérarchie typographique.
- [ ] [P2] Vérifier le contraste minimal recommandé (avec source).
- [ ] [P2] Vérifier la taille des zones tactiles (avec source).
- [ ] [P2] Créer le design system (boutons, champs, tableaux, messages).
- [ ] [P2] Dessiner les états des composants (normal, survol, actif, désactivé, erreur).
- [ ] [P2] Choisir l'outil de maquette et réaliser les maquettes.
- [ ] [P2] Organiser un test avec quelques utilisateurs.
- [ ] Relire les maquettes ensemble.

### 4. Note de recherche (3 à 5 lignes par piste, au moins une source fiable)
- [ ] [P1] Stockage du mot de passe, session ou jeton.
- [ ] [P1] Authentification et autorisation : où vérifier les droits.
- [ ] [P1] Route et adresse inexistante.
- [ ] [P1] Pagination côté client ou serveur, tri et filtres sans tout charger.
- [ ] [P1] Suppression logique ou définitive, donnée liée.
- [ ] [P2] Problème N+1 et identifiant inexistant.
- [ ] [P2] Où valider les données, double envoi.
- [ ] [P2] Indicateurs du métier, choix du graphique.
- [ ] [P2] Modifications demandant une vérification supplémentaire.
- [ ] [P2] États à prévoir par écran, erreur sans détail technique.
- [ ] Appuyer toute valeur chiffrée sur une source citée.
- [ ] Signaler clairement les points laissés ouverts.
- [ ] Relire les réponses de l'autre personne.

### 5. Intégration et sécurité
- [ ] Vérifier les routes et les réponses JSON.
- [ ] Vérifier les échanges XHR.
- [ ] Vérifier les autorisations côté serveur pour les 4 rôles.
- [ ] Sécuriser les sessions.
- [ ] Vérifier les prix et les stocks côté serveur.
- [ ] Utiliser des transactions SQL pour les commandes.
- [ ] Vérifier la cohérence des données.

### 6. Tests et finalisation
- [ ] Tester l'application complète avec chaque rôle.
- [ ] Uniformiser le design.
- [ ] Corriger les bugs.
- [ ] Vérifier les différents navigateurs et tailles d'écran.
- [ ] Rédiger le README (installation, lancement, comptes de test).
- [ ] Exporter les maquettes.
- [ ] Vérifier la checklist des livrables : dépôt Git, script SQL + jeu de données, maquettes, application fonctionnelle, note de recherche.

### 7. Démonstration
- [ ] S'inscrire.
- [ ] Créer un client et une commande.
- [ ] Filtrer une liste.
- [ ] Tenter une action interdite.
- [ ] Supprimer avec confirmation.
- [ ] Consulter le tableau de bord.
- [ ] Répéter la démo deux fois en inversant les rôles.
- [ ] Préparer un plan B (captures d'écran ou vidéo).
- [ ] Préparer la présentation finale.

---

## RÈGLES DE COLLABORATION

- Chaque personne développe ses fonctionnalités de bout en bout.
- Chaque personne travaille sur sa propre branche Git.
- Les contrats API sont définis ensemble.
- Les échanges frontend/backend utilisent XMLHttpRequest.
- Chaque module est testé avant intégration.
- Les Pull Requests sont relues par l'autre personne.
- Ne pas commencer le niveau 3 avant que les niveaux 1 et 2 soient stables.
- Toute décision technique est justifiée dans le fichier des décisions.
- Les deux personnes doivent comprendre l'ensemble du projet.
