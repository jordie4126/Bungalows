<?php
declare(strict_types=1);

namespace Bungalows;

use PDO;

/** Vérification des réservations confirmées et des fermetures. */
final class Disponibilite
{
    public function estLibre(PDO $db, int $idBungalow, string $arrivee, string $depart, ?int $idReservationExclue = null): bool
    {
        $filtreExclusion = $idReservationExclue === null
            ? ''
            : ' AND id != :id_exclue';

        $sql = <<<'SQL'
            SELECT COUNT(*)
            FROM (
                SELECT arrivee AS debut, depart AS fin
                FROM reservation
                WHERE id_bungalow = :id_bungalow
                  AND statut = :statut_confirmee
        SQL
            . $filtreExclusion . <<<'SQL'

                UNION ALL

                SELECT debut, fin
                FROM fermeture
                WHERE id_bungalow = :id_bungalow_fermeture
            ) AS periodes
            WHERE :arrivee < fin
              AND :depart > debut
        SQL;

        $stmt = $db->prepare($sql);
        $stmt->bindValue(':id_bungalow', $idBungalow, PDO::PARAM_INT);
        $stmt->bindValue(':statut_confirmee', 'CONFIRMEE', PDO::PARAM_STR);
        $stmt->bindValue(':id_bungalow_fermeture', $idBungalow, PDO::PARAM_INT);
        $stmt->bindValue(':arrivee', $arrivee, PDO::PARAM_STR);
        $stmt->bindValue(':depart', $depart, PDO::PARAM_STR);
        if ($idReservationExclue !== null) {
            $stmt->bindValue(':id_exclue', $idReservationExclue, PDO::PARAM_INT);
        }

        $stmt->execute();
        return (int) $stmt->fetchColumn() === 0;
    }
}
