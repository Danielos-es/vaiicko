<?php
namespace App\Auth;

use App\Models\User;
use Framework\Auth\SessionAuthenticator;
use Framework\Core\IIdentity;

class DatabaseAuthenticator extends SessionAuthenticator
{
    protected function authenticate(string $username, string $password): ?IIdentity
    {
        $accounts = User::getAll('username = ? AND active = 1', [$username]);
        $account = $accounts[0] ?? null;
        if (!$account || !password_verify($password, $account->passwordHash)) return null;
        return new UserIdentity((int)$account->id, $account->username, $account->role);
    }
}
