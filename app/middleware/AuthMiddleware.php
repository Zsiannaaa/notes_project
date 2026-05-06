<?php

namespace App\Middleware;

use Flight;

class AuthMiddleware
{
    public static function requireAuth(): void
    {
        if (!isset($_SESSION['user_id'])) {
            $_SESSION['flash_error'] = 'Please log in to continue.';
            Flight::redirect('/login');
            exit;
        }
    }

    public static function requireGuest(): void
    {
        if (isset($_SESSION['user_id'])) {
            Flight::redirect('/dashboard');
            exit;
        }
    }

    public static function requireAdmin(): void
    {
        self::requireAuth();

        if (($_SESSION['user_role'] ?? '') !== 'admin') {
            $_SESSION['flash_error'] = 'Access denied. Admin only.';
            Flight::redirect('/dashboard');
            exit;
        }
    }
}
