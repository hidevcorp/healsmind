<?php

declare(strict_types=1);

namespace App\Core;

final class RBAC
{
    public function allows(array $userRoles, array $requiredPermissions): bool
    {
        return count(array_intersect($userRoles, $requiredPermissions)) > 0;
    }
}
