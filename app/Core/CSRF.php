<?php
declare(strict_types=1);

namespace App\Core;

class Csrf
{
    private const SESSION_KEY = '_csrf_token';

    public static function token(): string
    {
        Session::start();

        if (!isset($_SESSION[self::SESSION_KEY])) {
            $_SESSION[self::SESSION_KEY] = bin2hex(random_bytes(32));
        }

        return $_SESSION[self::SESSION_KEY];
    }

    public static function verify(?string $tokenFromForm): bool
    {
        Session::start();

        $token = $_SESSION[self::SESSION_KEY] ?? '';
        if ($token == '' || $tokenFromForm == null) {
            return false;
        }
        return hash_equals($token, $tokenFromForm);
    }

    // helper in view
    public static function field(): string
    {
        $token = self::token();
        return '<input type="hidden" name="_csrf" value="' . htmlspecialchars($token, ENT_QUOTES, 'UTF-8') . '">';
    }
}
