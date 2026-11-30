<?php

declare(strict_types=1);

namespace App\Application\Service;

use App\Domain\Entity\User;

class UserFilterResolver
{
    public function resolve(?User $user): ?User
    {
        if (null === $user) {
            return null;
        }

        return $user->isAdmin() ? null : $user;
    }
}
