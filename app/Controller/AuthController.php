<?php

declare(strict_types=1);

namespace App\Controller;

use App\Utils\Auth;
use flight\Engine;

class AuthController
{
    /** @var Engine */
    private $app;

    /** @var Auth */
    private $auth;

    public function __construct(Engine $app, Auth $auth)
    {
        $this->app = $app;
        $this->auth = $auth;
    }

    public function showLogin(): void
    {
        $user = $this->auth->user();
        if ($user !== null) {
            $this->app->redirect('/' . Auth::homeFor((string) $user['role']));
            return;
        }

        $this->app->render('auth/connexion');
    }

    public function login(): void
    {
        $data = $this->app->request()->data;
        $identifiant = is_string($data['identifiant']) ? trim($data['identifiant']) : '';
        $motDePasse = is_string($data['mot_de_passe']) ? $data['mot_de_passe'] : '';

        if ($identifiant === '' || $motDePasse === '' || !$this->auth->attempt($identifiant, $motDePasse)) {
            $this->app->response()->status(422);
            $this->app->render('auth/connexion', [
                'erreur' => 'Identifiant ou mot de passe incorrect.',
                'identifiant' => $identifiant,
            ]);
            return;
        }

        $user = $this->auth->user();
        $this->app->redirect('/' . Auth::homeFor((string) ($user['role'] ?? '')));
    }

    public function logout(): void
    {
        $this->auth->logout();
        $this->app->redirect('/');
    }
}
