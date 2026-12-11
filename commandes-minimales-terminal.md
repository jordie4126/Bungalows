# Commandes minimales du terminal

Fiche mémo pour les séances de questions-réponses avec Git.
Sous Windows, utilisez **Git Bash** : toutes les commandes ci-dessous y fonctionnent.

---

## 0. Vérifier que Git est installé

Avant la séance, ouvrez un terminal et tapez :

```bash
git --version
```

- Si un numéro de version s'affiche (par exemple `git version 2.43.0`), tout est prêt.
- Si le terminal répond `command not found` ou `n'est pas reconnu`, installez Git :

| Système | Installation |
|---|---|
| Windows | Télécharger l'installateur sur [git-scm.com](https://git-scm.com), puis utiliser **Git Bash** |
| Linux (Ubuntu/Debian) | `sudo apt install git` |
| macOS | `xcode-select --install` |

Refermez puis rouvrez le terminal après l'installation, et relancez `git --version` pour vérifier.

---

## 1. Se repérer et se déplacer

| Commande | Rôle |
|---|---|
| `pwd` | Afficher le dossier dans lequel on se trouve |
| `ls` | Lister le contenu du dossier courant |
| `cd nom-du-dossier` | Entrer dans un dossier |
| `cd ..` | Remonter d'un niveau |
| `cd ~` | Revenir à son dossier personnel |

**Exemple** : après le clonage, vérifier que le dépôt est là puis y entrer.

```bash
ls
cd seance-01-mon-login
```

---

## 2. Voir et modifier le fichier de réponses

| Commande | Rôle |
|---|---|
| `cat reponses.md` | Afficher le contenu du fichier |
| `nano reponses.md` | Modifier le fichier dans le terminal |
| `code .` | Ouvrir le dossier dans VS Code (si installé) |

**Dans nano** :

| Raccourci | Action |
|---|---|
| `Ctrl + O` puis `Entrée` | Enregistrer |
| `Ctrl + X` | Quitter |

> Écrivez chaque réponse sous le titre de sa question (`## Q1`, `## Q2`…) sans modifier les titres.

---

## 3. Configurer l'accès SSH (une seule fois)

### Créer la clé

```bash
ssh-keygen -t ed25519
```

Appuyez sur `Entrée` pour accepter l'emplacement proposé. Choisissez une **phrase de passe** si vous travaillez sur un poste partagé.

### Afficher la clé publique

```bash
cat ~/.ssh/id_ed25519.pub
```

Copiez la ligne affichée, puis collez-la dans GitLab : **Profil → Préférences → Clés SSH → Ajouter une clé**.

### Tester la connexion

```bash
ssh -T -p 2222 git@ADRESSE-DU-SERVEUR
```

À la première connexion, le terminal demande de confirmer l'empreinte du serveur : répondez `yes`.
Un message de bienvenue avec votre nom d'utilisateur signifie que tout fonctionne.

> Le port (`2222`) et l'adresse du serveur vous seront communiqués par l'enseignant.

---

## 4. Réflexes utiles

| Touche | Action |
|---|---|
| `Tab` | Compléter automatiquement un nom de fichier ou de dossier |
| `↑` (flèche haut) | Rappeler la commande précédente |
| `Ctrl + C` | Interrompre une commande bloquée |
| `clear` | Nettoyer l'écran du terminal |

---

