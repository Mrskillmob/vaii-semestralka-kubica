<?php

namespace App\Auth;

use Framework\Http\HttpException;
use Framework\Http\Request;

class Csrf
{
    public static function token(): string
    {
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }

        return $_SESSION['csrf_token'];
    }

    public static function validate(Request $request): void
    {
        $expected = $_SESSION['csrf_token'] ?? null;
        $submitted = $request->post('csrf_token');

        if (
            !is_string($expected) ||
            $expected === '' ||
            !is_string($submitted) ||
            !hash_equals($expected, $submitted)
        ) {
            throw new HttpException(403);
        }
    }
}
