<?php
declare(strict_types=1);

/**
 * EntrenadoresController — CRUD de entrenadores con DataTables.
 */
class EntrenadoresController extends Controller
{
    public function index(): void
    {
        $this->exigirLogin();
        $m = $this->modelo('Entrenador');
        $this->vista('entrenadores/index', [
            'titulo'       => 'Entrenadores',
            'entrenadores' => $m->obtenerTodos(),
        ]);
    }

    public function crear(): void
    {
        $this->exigirRol(['Administrador']);
        $m = $this->modelo('Entrenador');

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->validarCsrf();
            $m->insertar($this->datosForm());
            $this->redirigir('entrenadores');
            return;
        }
        $this->vista('entrenadores/crear', [
            'titulo' => 'Registrar Entrenador',
            'csrf'   => $this->tokenCsrf(),
        ]);
    }

    public function editar(string $id = '0'): void
    {
        $this->exigirRol(['Administrador']);
        $id = (int) $id;
        $m = $this->modelo('Entrenador');
        $entrenador = $m->obtenerPorId($id);
        if ($entrenador === null) {
            $this->redirigir('entrenadores');
            return;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->validarCsrf();
            $m->actualizar($id, $this->datosForm());
            $this->redirigir('entrenadores');
            return;
        }
        $this->vista('entrenadores/editar', [
            'titulo'     => 'Editar Entrenador',
            'entrenador' => $entrenador,
            'csrf'       => $this->tokenCsrf(),
        ]);
    }

    public function eliminar(string $id = '0'): void
    {
        $this->exigirRol(['Administrador']);
        $this->modelo('Entrenador')->eliminar((int) $id);
        $this->redirigir('entrenadores');
    }

    /** Extrae y normaliza datos del formulario. */
    private function datosForm(): array
    {
        return [
            'nombre_entrenador'    => trim($_POST['nombre_entrenador'] ?? ''),
            'snombre_entrenador'   => trim($_POST['snombre_entrenador'] ?? '') ?: null,
            'apellido_entrenador'  => trim($_POST['apellido_entrenador'] ?? ''),
            'sapellido_entrenador' => trim($_POST['sapellido_entrenador'] ?? '') ?: null,
            'cedula_entrenador'    => trim($_POST['cedula_entrenador'] ?? ''),
            'telefono'             => trim($_POST['telefono'] ?? '') ?: null,
            'correo'               => trim($_POST['correo'] ?? '') ?: null,
        ];
    }
}
