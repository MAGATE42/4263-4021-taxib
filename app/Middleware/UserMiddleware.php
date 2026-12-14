<?php

declare(strict_types=1);

namespace App\Middleware;

class UserMiddleware extends RoleMiddleware
{
    protected const ROLE = 'user';
}
