<?php

declare(strict_types=1);

namespace App\Controller;

use App\Model\VoyageRecherche;
use flight\Engine;

class VoyageController
{
    /** @var Engine */
    private $app;

    /** @var VoyageRecherche */
    private $voyages;

    public function __construct(Engine $app, VoyageRecherche $voyages)
    {
        $this->app = $app;
        $this->voyages = $voyages;
    }

    public function index(): void
    {
        $query = $this->app->request()->query;
        $filtres = [];
        foreach (['depart', 'arrivee', 'date', 'categorie', 'tri'] as $cle) {
            $filtres[$cle] = is_string($query[$cle]) ? trim($query[$cle]) : '';
        }

        $this->app->render('voyages/index', [
            'voyages' => $this->voyages->rechercher($filtres, date('Y-m-d H:i')),
            'filtres' => $filtres,
            'choix' => $this->voyages->choix(),
        ]);
    }

    /**
     * @param string|int $id
     */
    public function show($id): void
    {
        $voyage = $this->voyages->trouver((int) $id, date('Y-m-d H:i'));

        if ($voyage === null) {
            $this->app->halt(404, 'Voyage introuvable ou plus disponible.');
            return;
        }

        $this->app->render('voyages/detail', ['voyage' => $voyage]);
    }
}
