#!/bin/sh
# Un commit par étape (à lancer une fois, depuis ce dossier)
git init
git add schema.md reponses_pieges.md
git add migrations/etape_01.sql verifications.sql && git commit -m "Étape 01 : la liste de mes plats avec leur prix"
git add migrations/etape_02.sql && git commit -m "Étape 02 : je range mes plats par catégorie"
git add migrations/etape_03.sql && git commit -m "Étape 03 : j'enregistre les commandes"
git add migrations/etape_04.sql && git commit -m "Étape 04 : reconnaître les habitués"
git add migrations/etape_05.sql && git commit -m "Étape 05 : serveurs et tables"
