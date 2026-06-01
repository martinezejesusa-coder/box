<?php
declare(strict_types=1);

/**
 * TorneosController — CRUD de torneos con DataTables.
 */
class TorneosController extends Controller
{
    public function index(): void
    {
        $this->exigirLogin();
        $m = $this->modelo('Torneo');
        $this->vista('torneos/index', [
            'titulo'  => 'Torneos',
            'torneos' => $m->obtenerTodos(),
        ]);
    }

    public function crear(): void
    {
        $this->exigirRol(['Administrador']);
        $m = $this->modelo('Torneo');
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->validarCsrf();
            $m->insertar($this->datosForm());
            $this->redirigir('torneos');
            return;
        }
        $this->vista('torneos/crear', [
            'titulo' => 'Registrar Torneo',
            'csrf'   => $this->tokenCsrf(),
        ]);
    }

    public function editar(string $id = '0'): void
    {
        $this->exigirRol(['Administrador']);
        $id = (int) $id;
        $m = $this->modelo('Torneo');
        $torneo = $m->obtenerPorId($id);
        if ($torneo === null) {
            $this->redirigir('torneos');
            return;
        }
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->validarCsrf();
            $m->actualizar($id, $this->datosForm());
            $this->redirigir('torneos');
            return;
        }
        $this->vista('torneos/editar', [
            'titulo' => 'Editar Torneo',
            'torneo' => $torneo,
            'csrf'   => $this->tokenCsrf(),
        ]);
    }

    public function eliminar(string $id = '0'): void
    {
        $this->exigirRol(['Administrador']);
        $this->modelo('Torneo')->eliminar((int) $id);
        $this->redirigir('torneos');
    }

    private function datosForm(): array
    {
        return [
            'nombre'       => trim($_POST['nombre'] ?? ''),
            'fecha_inicio' => $_POST['fecha_inicio'] ?: null,
            'fecha_fin'    => $_POST['fecha_fin'] ?: null,
            'sede'         => trim($_POST['sede'] ?? '') ?: null,
            'estado'       => $_POST['estado'] ?? 'proximo',
        ];
    }
}
