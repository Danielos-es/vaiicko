<?php
namespace App\Security;

use App\Auth\UserIdentity;
use App\Models\User;
use Framework\Auth\AppUser;

class Access
{
    public static function isAdmin(AppUser $current): bool
    {
        $identity = $current->getIdentity();
        if (!$identity instanceof UserIdentity || !$identity->isAdmin()) return false;
        $account = User::getOne($identity->getId());
        return $account !== null && (int)$account->active === 1 && $account->role === 'admin';
    }
}
