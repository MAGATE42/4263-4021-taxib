<?php

declare(strict_types=1);

namespace App\Middleware;

class AdminMiddleware extends RoleMiddleware
{
    protected const ROLE = 'admin';
}
