<?php
declare(strict_types=1);

/**
 * UsuariosController — CRUD de usuarios. Solo Administrador.
 */
class UsuariosController extends Controller
{
    public function index(): void
    {
        $this->exigirRol(['Administrador']);
        $m = $this->modelo('Usuario');
        $this->vista('usuarios/index', [
            'titulo'   => 'Usuarios',
            'usuarios' => $m->obtenerTodos(),
        ]);
    }

    public function crear(): void
    {
        $this->exigirRol(['Administrador']);
        $m = $this->modelo('Usuario');
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->validarCsrf();
            $m->insertar([
                'username'      => trim($_POST['username'] ?? ''),
                'password_hash' => password_hash($_POST['password'] ?? '', PASSWORD_BCRYPT),
                'rol'           => $_POST['rol'] ?? 'Consulta',
                'activo'        => isset($_POST['activo']) ? 1 : 0,
            ]);
            $this->redirigir('usuarios');
            return;
        }
        $this->vista('usuarios/crear', [
            'titulo' => 'Registrar Usuario',
            'csrf'   => $this->tokenCsrf(),
        ]);
    }

    public function editar(string $id = '0'): void
    {
        $this->exigirRol(['Administrador']);
        $id = (int) $id;
        $m = $this->modelo('Usuario');
        $usuario = $m->obtenerPorId($id);
        if ($usuario === null) {
            $this->redirigir('usuarios');
            return;
        }
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->validarCsrf();
            $datos = [
                'username' => trim($_POST['username'] ?? ''),
                'rol'      => $_POST['rol'] ?? 'Consulta',
                'activo'   => isset($_POST['activo']) ? 1 : 0,
            ];
            // Solo actualizar contraseña si se especificó una nueva
            if (!empty($_POST['password'])) {
                $datos['password_hash'] = password_hash($_POST['password'], PASSWORD_BCRYPT);
            }
            $m->actualizar($id, $datos);
            $this->redirigir('usuarios');
            return;
        }
        $this->vista('usuarios/editar', [
            'titulo'  => 'Editar Usuario',
            'usuario' => $usuario,
            'csrf'    => $this->tokenCsrf(),
        ]);
    }

    public function eliminar(string $id = '0'): void
    {
        $this->exigirRol(['Administrador']);
        $this->modelo('Usuario')->eliminar((int) $id);
        $this->redirigir('usuarios');
    }
}
