<?php

declare(strict_types=1);

namespace App\Utils;

use flight\Session;

/** Jeton anti-CSRF conservé en session. */
class Csrf
{
    /** @var Session */
    private $session;

    public function __construct(Session $session)
    {
        $this->session = $session;
    }

    public function token(): string
    {
        $token = $this->session->get('csrf_token');
        if (!is_string($token)) {
            $token = bin2hex(random_bytes(32));
            $this->session->set('csrf_token', $token);
        }

        return $token;
    }

    /**
     * @param mixed $sent
     */
    public function isValid($sent): bool
    {
        $token = $this->session->get('csrf_token');

        return is_string($token) && is_string($sent) && hash_equals($token, $sent);
    }
}
