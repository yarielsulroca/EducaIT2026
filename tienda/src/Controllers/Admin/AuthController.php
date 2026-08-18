<?php

declare(strict_types=1);

namespace Tienda\Controllers\Admin;

use Tienda\Support\Auth;
use Tienda\Support\Csrf;
use Tienda\Support\Flash;
use Tienda\Support\View;

/**
 * Login / logout del panel admin.
 */
final class AuthController
{
    /**
     * Muestra el formulario de login.
     */
    public function showLogin(): void
    {
        if (Auth::check()) {
            header('Location: /admin/products');
            exit;
        }

        View::render('admin/auth/login', [
            'title' => 'Login Admin',
            'flash' => Flash::get(),
        ], 'layouts/admin');
    }

    /**
     * Procesa el login (POST).
     */
    public function login(): void
    {
        if (!Csrf::validate($_POST['_csrf'] ?? null)) {
            http_response_code(419);
            echo 'Token CSRF inválido.';
            exit;
        }

        $user = trim((string) ($_POST['usuario'] ?? ''));
        $pass = (string) ($_POST['password'] ?? '');

        if (Auth::attempt($user, $pass)) {
            Flash::set('success', 'Bienvenido al panel.');
            header('Location: /admin/products');
            exit;
        }

        Flash::set('error', 'Usuario o contraseña incorrectos.');
        header('Location: /admin/login');
        exit;
    }

    /**
     * Cierra sesión.
     */
    public function logout(): void
    {
        Auth::logout();
        Flash::set('success', 'Sesión cerrada.');
        header('Location: /admin/login');
        exit;
    }
}
