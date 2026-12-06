<?php
namespace App\Security;

use Framework\Http\Request;

class Csrf
{
    public static function token(): string
    {
        if (!isset($_SESSION['booklist.csrf'])) {
            $_SESSION['booklist.csrf'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['booklist.csrf'];
    }

    public static function valid(Request $request): bool
    {
        $sent = $request->post('csrf_token');
        return $request->isPost() && is_string($sent) && hash_equals(self::token(), $sent);
    }
}
