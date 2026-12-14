<?php

declare(strict_types=1);

namespace App\Utils;

use flight\database\SimplePdo;
use flight\Session;

/**
 * Connexion, déconnexion et utilisateur courant.
 * Le compte est relu en base à chaque requête : un compte désactivé perd l'accès aussitôt.
 */
class Auth
{
    /** Hash factice : garde un temps de réponse proche quand le compte n'existe pas. */
    private const HASH_FACTICE = '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi';

    /** @var SimplePdo */
    private $db;

    /** @var Session */
    private $session;

    public function __construct(SimplePdo $db, Session $session)
    {
        $this->db = $db;
        $this->session = $session;
    }

    /** Identifiant = téléphone ou e-mail. */
    public function attempt(string $identifiant, string $motDePasse): bool
    {
        $statement = $this->db->prepare(
            "SELECT id, mot_de_passe FROM user
             WHERE (telephone = ? OR email = ?) AND statut = 'active' AND deleted_at IS NULL"
        );
        $statement->execute([$identifiant, $identifiant]);
        $row = $statement->fetch(\PDO::FETCH_ASSOC);

        $hash = is_array($row) ? (string) $row['mot_de_passe'] : self::HASH_FACTICE;
        if (!password_verify($motDePasse, $hash) || !is_array($row)) {
            return false;
        }

        // Nouvel identifiant de session après connexion (fixation de session)
        $this->session->clear();
        $this->session->regenerate(true);
        $this->session->set('user_id', (int) $row['id']);

        return true;
    }

    /**
     * @return array<string,mixed>|null
     */
    public function user(): ?array
    {
        $id = $this->session->get('user_id');
        if ($id === null) {
            return null;
        }

        $statement = $this->db->prepare(
            "SELECT id, nom, prenom, role FROM user
             WHERE id = ? AND statut = 'active' AND deleted_at IS NULL"
        );
        $statement->execute([$id]);
        $row = $statement->fetch(\PDO::FETCH_ASSOC);

        return is_array($row) ? $row : null;
    }

    public function logout(): void
    {
        $this->session->clear();
        $this->session->regenerate(true);
    }

    /** Page d'arrivée selon le rôle. */
    public static function homeFor(string $role): string
    {
        $pages = ['admin' => 'admin', 'manager' => 'gestion', 'user' => 'mon-espace'];

        return $pages[$role] ?? '';
    }
}
