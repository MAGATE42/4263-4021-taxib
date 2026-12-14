<?php

declare(strict_types=1);

namespace App\Middleware;

class ManagerMiddleware extends RoleMiddleware
{
    protected const ROLE = 'manager';
}
