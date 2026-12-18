<?php
declare(strict_types=1);

namespace Bungalows;

/** Règles tarifaires liées aux saisons, aux week-ends et à la durée minimale. */
final class Tarification
{
    /** Retourne le nom de la saison correspondant à une nuit. */
    public function saison(string $nuit): string
    {
        $date = Dates::lire($nuit);
        if ($date === null) {
            throw new \InvalidArgumentException('La date de la nuit est invalide.');
        }

        $moisJour = $date->format('m-d');
        if (($moisJour >= '07-15' && $moisJour <= '09-15')
            || $moisJour >= '12-15'
            || $moisJour <= '01-05') {
            return 'haute';
        }

        if (($moisJour >= '05-01' && $moisJour <= '07-14')
            || ($moisJour >= '09-16' && $moisJour <= '11-30')) {
            return 'moyenne';
        }

        return 'basse';
    }

    /** Retourne le coefficient de saison en pourcentage. */
    public function coefficientSaison(string $nuit): int
    {
        return match ($this->saison($nuit)) {
            'haute' => 150,
            'moyenne' => 120,
            default => 100,
        };
    }

    /** Prix d'une nuit, avec la majoration de 20 % du vendredi et du samedi. */
    public function prixNuit(int $prixBase, string $nuit): int
    {
        $date = Dates::lire($nuit);
        if ($date === null) {
            throw new \InvalidArgumentException('La date de la nuit est invalide.');
        }

        $coefficientWeekend = in_array($date->format('N'), ['5', '6'], true) ? 120 : 100;
        $numerateur = $prixBase * $this->coefficientSaison($nuit) * $coefficientWeekend;

        return intdiv($numerateur + 5000, 10000);
    }

    /** @return array<array{0: string, 1: int}> Paires [date de nuit, prix]. */
    public function detailNuits(int $prixBase, string $arrivee, string $depart): array
    {
        return array_map(
            fn (string $nuit): array => [$nuit, $this->prixNuit($prixBase, $nuit)],
            Dates::nuits($arrivee, $depart)
        );
    }

    /** Nombre minimal de nuits requis par le séjour, selon les nuits qu'il contient. */
    public function minimumNuits(string $arrivee, string $depart): int
    {
        $contientNoel = false;
        $contientHauteSaison = false;

        foreach (Dates::nuits($arrivee, $depart) as $nuit) {
            $moisJour = substr($nuit, 5);
            if ($moisJour >= '12-24' || $moisJour <= '01-01') {
                $contientNoel = true;
            }
            if ($this->saison($nuit) === 'haute') {
                $contientHauteSaison = true;
            }
        }

        if ($contientNoel) {
            return 5;
        }
        if ($contientHauteSaison) {
            return 3;
        }
        return 1;
    }
}
