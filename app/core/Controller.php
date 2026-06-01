<?php
declare(strict_types=1);

/**
 * Clase Controller
 * --------------------------------------------------------------
 * Controlador base del que heredan todos los controladores del
 * sistema. Provee utilidades para cargar modelos, renderizar
 * vistas, controlar autenticación y proteger por rol.
 * --------------------------------------------------------------
 */
abstract class Controller
{
    /**
     * Carga e instancia un modelo del directorio app/models.
     *
     * @param string $modelo Nombre del archivo/clase del modelo.
     * @return object Instancia del modelo solicitado.
     */
    protected function modelo(string $modelo): object
    {
        $ruta = '../app/models/' . $modelo . '.php';
        if (!file_exists($ruta)) {
            die("Modelo no encontrado: {$modelo}");
        }
        require_once $ruta;
        return new $modelo();
    }

    /**
     * Renderiza una vista pasando datos opcionales.
     *
     * @param string $vista Ruta de la vista, ej: 'atletas/index'.
     * @param array<string,mixed> $datos Variables disponibles en la vista.
     */
    protected function vista(string $vista, array $datos = []): void
    {
        $ruta = '../app/views/' . $vista . '.php';
        if (!file_exists($ruta)) {
            die("Vista no encontrada: {$vista}");
        }
        // Las claves del arreglo se convierten en variables locales
        extract($datos);
        require_once '../app/views/layouts/header.php';
        require_once $ruta;
        require_once '../app/views/layouts/footer.php';
    }

    /**
     * Verifica que exista una sesión activa. Si no, redirige al login.
     */
    protected function exigirLogin(): void
    {
        if (!isset($_SESSION['usuario_id'])) {
            header('Location: ' . URL_BASE . '/auth/login');
            exit;
        }
    }

    /**
     * Verifica que el usuario en sesión tenga uno de los roles permitidos.
     *
     * @param array<int,string> $rolesPermitidos Ej: ['Administrador','Entrenador'].
     */
    protected function exigirRol(array $rolesPermitidos): void
    {
        $this->exigirLogin();
        if (!in_array($_SESSION['usuario_rol'] ?? '', $rolesPermitidos, true)) {
            http_response_code(403);
            die('Acceso denegado: no tiene permisos para esta sección.');
        }
    }

    /**
     * Genera (si no existe) y devuelve el token CSRF de la sesión.
     */
    protected function tokenCsrf(): string
    {
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf_token'];
    }

    /**
     * Verifica que el token CSRF enviado en POST coincida con el de sesión.
     */
    protected function validarCsrf(): void
    {
        $enviado = $_POST['csrf_token'] ?? '';
        if (!hash_equals($_SESSION['csrf_token'] ?? '', $enviado)) {
            http_response_code(419);
            die('Token CSRF inválido. Vuelva a cargar el formulario.');
        }
    }

    /**
     * Redirige a una ruta interna del sistema.
     */
    protected function redirigir(string $ruta): void
    {
        header('Location: ' . URL_BASE . '/' . ltrim($ruta, '/'));
        exit;
    }
}
