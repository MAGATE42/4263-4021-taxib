<?php

declare(strict_types=1);

namespace App\Controller;

use flight\Engine;

/** Pages d'accueil des trois espaces (à compléter). */
class EspaceController
{
    /** @var Engine */
    private $app;

    public function __construct(Engine $app)
    {
        $this->app = $app;
    }

    public function voyageur(): void
    {
        $this->app->render('espace/index', ['titre' => 'Mon espace']);
    }

    public function gestion(): void
    {
        $this->app->render('espace/index', ['titre' => 'Espace gestionnaire']);
    }

    public function admin(): void
    {
        $this->app->render('espace/index', ['titre' => 'Espace administrateur']);
    }
}
