#!/bin/sh
git add migrations/etape_06.sql schema.md reponses_pieges.md verifications.sql
git commit -m "Étape 06 : les paiements (espèces, MVola, Orange Money, Airtel Money)"
git add migrations/etape_07.sql verifications.sql schema.md reponses_pieges.md
git commit -m "Étape 07 : les prix changent, les anciennes factures gardent l'ancien prix"
