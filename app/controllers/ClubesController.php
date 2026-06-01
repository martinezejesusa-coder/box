<?php
declare(strict_types=1);

/**
 * ClubesController — CRUD de clubes con DataTables.
 */
class ClubesController extends Controller
{
    public function index(): void
    {
        $this->exigirLogin();
        $m = $this->modelo('Club');
        $this->vista('clubes/index', [
            'titulo' => 'Clubes',
            'clubes' => $m->obtenerTodosConEntrenador(),
        ]);
    }

    public function crear(): void
    {
        $this->exigirRol(['Administrador']);
        $m  = $this->modelo('Club');
        $em = $this->modelo('Entrenador');

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->validarCsrf();
            $m->insertar($this->datosForm());
            $this->redirigir('clubes');
            return;
        }
        $this->vista('clubes/crear', [
            'titulo'       => 'Registrar Club',
            'entrenadores' => $em->obtenerTodos(),
            'csrf'         => $this->tokenCsrf(),
        ]);
    }

    public function editar(string $id = '0'): void
    {
        $this->exigirRol(['Administrador']);
        $id = (int) $id;
        $m  = $this->modelo('Club');
        $em = $this->modelo('Entrenador');
        $club = $m->obtenerPorId($id);
        if ($club === null) {
            $this->redirigir('clubes');
            return;
        }
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->validarCsrf();
            $m->actualizar($id, $this->datosForm());
            $this->redirigir('clubes');
            return;
        }
        $this->vista('clubes/editar', [
            'titulo'       => 'Editar Club',
            'club'         => $club,
            'entrenadores' => $em->obtenerTodos(),
            'csrf'         => $this->tokenCsrf(),
        ]);
    }

    public function eliminar(string $id = '0'): void
    {
        $this->exigirRol(['Administrador']);
        $this->modelo('Club')->eliminar((int) $id);
        $this->redirigir('clubes');
    }

    private function datosForm(): array
    {
        return [
            'id_entrenador' => $_POST['id_entrenador'] !== '' ? (int) $_POST['id_entrenador'] : null,
            'nombre_club'   => trim($_POST['nombre_club'] ?? ''),
            'ubicacion'     => trim($_POST['ubicacion'] ?? '') ?: null,
            'telefono'      => trim($_POST['telefono'] ?? '') ?: null,
            'correo'        => trim($_POST['correo'] ?? '') ?: null,
            'logo'          => trim($_POST['logo'] ?? '') ?: null,
        ];
    }
}
