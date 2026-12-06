<?php

namespace App\Auth;

use App\Models\User;
use Framework\Auth\SessionAuthenticator;
use Framework\Core\IIdentity;

class DbAuthenticator extends SessionAuthenticator
{
    protected function authenticate(
        string $username,
        string $password
    ): ?IIdentity {

        $email = trim($username);

        $users = User::getAll(
            'email = ?',
            [$email]
        );

        $user = $users[0] ?? null;

        if ($user === null) {
            return null;
        }

        if (!password_verify($password, $user->getPassword())) {
            return null;
        }

        if (!session_regenerate_id(true)) {
            return null;
        }

        return new UserIdentity(
            $user->getId(),
            $user->getName(),
            $user->getRole()
        );
    }
}
