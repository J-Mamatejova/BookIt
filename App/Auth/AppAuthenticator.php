<?php

namespace App\Auth;

use Framework\Auth\SessionAuthenticator;
use Framework\Core\IIdentity;
use Framework\DB\Connection;

class AppAuthenticator extends SessionAuthenticator
{
    protected function authenticate(string $username, string $password): ?IIdentity
    {
        $statement = Connection::getInstance()->prepare(
            'SELECT id, username, password, role, provider_id FROM users WHERE username = ? LIMIT 1'
        );
        $statement->execute([$username]);
        $user = $statement->fetch(\PDO::FETCH_ASSOC);

        if ($user === false || !password_verify($password, $user['password'])) {
            return null;
        }

        return new UserIdentity(
            (int)$user['id'],
            $user['username'],
            $user['role'],
            $user['provider_id'] === null ? null : (int)$user['provider_id']
        );
    }
}
