<?php
declare(strict_types=1);

namespace Bungalows;

/** Validation des données de base d'une demande de séjour. */
final class DemandeValidation
{
    /** @return array<string> */
    public function valider(array $demande, ?array $bungalow, string $jour): array
    {
        $erreurs = [];

        if ($bungalow === null) {
            $erreurs[] = 'Le numéro du bungalow n’existe pas.';
        }

        $arrivee = Dates::lire((string) ($demande['arrivee'] ?? ''));
        $depart = Dates::lire((string) ($demande['depart'] ?? ''));

        if ($arrivee === null || $depart === null) {
            return array_values(array_unique(array_merge(['La date d’arrivée ou de départ est invalide.'], $erreurs)));
        }

        $arriveeTexte = $arrivee->format('Y-m-d');
        $departTexte = $depart->format('Y-m-d');

        $jourValide = Dates::lire($jour);
        if ($jourValide !== null && $arriveeTexte < $jourValide->format('Y-m-d')) {
            $erreurs[] = 'La date d’arrivée est dans le passé.';
        }

        if ($departTexte <= $arriveeTexte) {
            $erreurs[] = 'Le départ doit être strictement après l’arrivée.';
        } elseif (Dates::ecartJours($arriveeTexte, $departTexte) > 30) {
            $erreurs[] = 'Le séjour ne peut pas dépasser 30 nuits.';
        }

        $adultes = (int) ($demande['adultes'] ?? 0);
        $enfants = (int) ($demande['enfants'] ?? 0);

        if ($adultes < 1) {
            $erreurs[] = 'Le séjour doit comporter au moins un adulte.';
        }

        if ($enfants < 0) {
            $erreurs[] = 'Le nombre d’enfants ne peut pas être négatif.';
        } elseif ($bungalow !== null) {
            $places = $adultes + intdiv($enfants + 1, 2);
            if ($places > (int) $bungalow['capacite']) {
                $erreurs[] = 'La capacité du bungalow est dépassée.';
            }
        }

        return array_values(array_unique($erreurs));
    }
}
