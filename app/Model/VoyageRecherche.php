<?php

declare(strict_types=1);

namespace App\Model;

use flight\database\SimplePdo;
use PDO;

/** Lecture des départs ouverts au public. */
class VoyageRecherche
{
    /** Liste blanche : la valeur reçue n'est jamais injectée dans le SQL. */
    public const TRIS = [
        'date'  => 't.date_depart, t.heure_depart',
        'prix'  => 't.prix, t.date_depart, t.heure_depart',
        'prix_desc' => 't.prix DESC, t.date_depart, t.heure_depart',
    ];

    private const SELECTION = "
        SELECT t.id, t.date_depart, t.heure_depart, t.prix,
               r.ville_depart, r.ville_arrivee, r.distance,
               c.nom AS categorie, c.description AS categorie_description,
               v.modele,
               (SELECT COUNT(*) FROM seat s WHERE s.vehicle_id = v.id AND s.statut = 'active') AS places
        FROM trip t
        JOIN route r    ON r.id = t.route_id    AND r.statut = 'active' AND r.deleted_at IS NULL
        JOIN category c ON c.id = t.category_id AND c.statut = 'active' AND c.deleted_at IS NULL
        JOIN vehicle v  ON v.id = t.vehicle_id  AND v.statut = 'active' AND v.deleted_at IS NULL
        WHERE t.statut = 'scheduled' AND (t.date_depart || ' ' || t.heure_depart) > ?";

    /** @var SimplePdo */
    private $db;

    public function __construct(SimplePdo $db)
    {
        $this->db = $db;
    }

    /**
     * @param array<string,string> $filtres depart, arrivee, date, categorie, tri
     * @return array<int,array<string,mixed>>
     */
    public function rechercher(array $filtres, string $maintenant): array
    {
        $sql = self::SELECTION;
        $valeurs = [$maintenant];
        $colonnes = [
            'depart' => 'r.ville_depart',
            'arrivee' => 'r.ville_arrivee',
            'date' => 't.date_depart',
            'categorie' => 'c.nom',
        ];

        foreach ($colonnes as $cle => $colonne) {
            if (($filtres[$cle] ?? '') !== '') {
                $sql .= " AND {$colonne} = ?";
                $valeurs[] = $filtres[$cle];
            }
        }

        $sql .= ' ORDER BY ' . (self::TRIS[$filtres['tri'] ?? ''] ?? self::TRIS['date']);

        return $this->lignes($sql, $valeurs);
    }

    /**
     * @return array<string,mixed>|null
     */
    public function trouver(int $id, string $maintenant): ?array
    {
        return $this->lignes(self::SELECTION . ' AND t.id = ?', [$maintenant, $id])[0] ?? null;
    }

    /**
     * Valeurs proposées dans les listes du formulaire.
     *
     * @return array<string,array<int,mixed>>
     */
    public function choix(): array
    {
        $requetes = [
            'departs' => "SELECT DISTINCT ville_depart AS v FROM route WHERE statut = 'active' AND deleted_at IS NULL ORDER BY v",
            'arrivees' => "SELECT DISTINCT ville_arrivee AS v FROM route WHERE statut = 'active' AND deleted_at IS NULL ORDER BY v",
            'categories' => "SELECT nom AS v FROM category WHERE statut = 'active' AND deleted_at IS NULL ORDER BY v",
        ];

        $choix = [];
        foreach ($requetes as $cle => $sql) {
            $choix[$cle] = array_column($this->lignes($sql, []), 'v');
        }

        return $choix;
    }

    /**
     * @param array<int,mixed> $valeurs
     * @return array<int,array<string,mixed>>
     */
    private function lignes(string $sql, array $valeurs): array
    {
        $statement = $this->db->prepare($sql);
        $statement->execute($valeurs);

        return $statement->fetchAll(PDO::FETCH_ASSOC);
    }
}
