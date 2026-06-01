<?php
declare(strict_types=1);

/**
 * AuthController
 * Maneja inicio y cierre de sesión.
 */
class AuthController extends Controller
{
    /**
     * Muestra el formulario de inicio de sesión.
     * Si las credenciales POST son válidas, crea la sesión.
     */
    public function login(): void
    {
        $error = null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->validarCsrf();
            $username = trim($_POST['username'] ?? '');
            $password = $_POST['password'] ?? '';

            /** @var Usuario $usuarioModelo */
            $usuarioModelo = $this->modelo('Usuario');
            $u = $usuarioModelo->buscarPorUsername($username);

            if ($u !== null && (int) $u->activo === 1 && password_verify($password, $u->password_hash)) {
                $_SESSION['usuario_id']       = (int) $u->id;
                $_SESSION['usuario_username'] = $u->username;
                $_SESSION['usuario_rol']      = $u->rol;
                $this->redirigir('dashboard');
                return;
            }

            $error = 'Credenciales inválidas o usuario inactivo.';
        }

        // Render sin layout principal: vista de login independiente
        $datos = ['error' => $error, 'csrf' => $this->tokenCsrf()];
        extract($datos);
        require '../app/views/auth/login.php';
    }

    /**
     * Destruye la sesión y vuelve al login.
     */
    public function logout(): void
    {
        session_unset();
        session_destroy();
        header('Location: ' . URL_BASE . '/auth/login');
        exit;
    }
}
