<?php

declare(strict_types=1);

namespace App\Middleware;

use App\Utils\Csrf;
use flight\Engine;

class CsrfMiddleware
{
    /** @var Engine */
    private $app;

    /** @var Csrf */
    private $csrf;

    public function __construct(Engine $app, Csrf $csrf)
    {
        $this->app = $app;
        $this->csrf = $csrf;
    }

    /**
     * @param array<string,mixed> $params
     */
    public function before(array $params): void
    {
        $request = $this->app->request();
        if ($request->method === 'POST' && !$this->csrf->isValid($request->data['_csrf'] ?? null)) {
            $this->app->halt(403, 'Formulaire expiré. Rechargez la page puis réessayez.');
        }
    }
}
