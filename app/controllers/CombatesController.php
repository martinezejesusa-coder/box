<?php
declare(strict_types=1);

/**
 * CombatesController — CRUD de combates con DataTables.
 */
class CombatesController extends Controller
{
    public function index(): void
    {
        $this->exigirLogin();
        $m = $this->modelo('Combate');
        $this->vista('combates/index', [
            'titulo'   => 'Combates',
            'combates' => $m->obtenerTodosConRelaciones(),
        ]);
    }

    public function crear(): void
    {
        $this->exigirRol(['Administrador', 'Entrenador']);
        $m  = $this->modelo('Combate');
        $am = $this->modelo('Atleta');
        $tm = $this->modelo('Torneo');

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->validarCsrf();
            $m->insertar($this->datosForm());
            $this->redirigir('combates');
            return;
        }
        $this->vista('combates/crear', [
            'titulo'  => 'Registrar Combate',
            'atletas' => $am->obtenerTodos(),
            'torneos' => $tm->obtenerTodos(),
            'csrf'    => $this->tokenCsrf(),
        ]);
    }

    public function editar(string $id = '0'): void
    {
        $this->exigirRol(['Administrador', 'Entrenador']);
        $id = (int) $id;
        $m  = $this->modelo('Combate');
        $combate = $m->obtenerPorId($id);
        if ($combate === null) {
            $this->redirigir('combates');
            return;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->validarCsrf();
            $m->actualizar($id, $this->datosForm());
            $this->redirigir('combates');
            return;
        }

        $am = $this->modelo('Atleta');
        $tm = $this->modelo('Torneo');
        $this->vista('combates/editar', [
            'titulo'  => 'Editar Combate',
            'combate' => $combate,
            'atletas' => $am->obtenerTodos(),
            'torneos' => $tm->obtenerTodos(),
            'csrf'    => $this->tokenCsrf(),
        ]);
    }

    public function eliminar(string $id = '0'): void
    {
        $this->exigirRol(['Administrador']);
        $this->modelo('Combate')->eliminar((int) $id);
        $this->redirigir('combates');
    }

    private function datosForm(): array
    {
        return [
            'id_torneo'           => $_POST['id_torneo'] !== '' ? (int) $_POST['id_torneo'] : null,
            'id_atleta_local'     => (int) ($_POST['id_atleta_local'] ?? 0),
            'id_atleta_visitante' => (int) ($_POST['id_atleta_visitante'] ?? 0),
            'fecha'               => $_POST['fecha'] ?? date('Y-m-d'),
            'ronda'               => (int) ($_POST['ronda'] ?? 1),
            'resultado'           => $_POST['resultado'] ?? 'Pendiente',
            'modalidad'           => trim($_POST['modalidad'] ?? '') ?: null,
        ];
    }
}
