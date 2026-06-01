<?php
declare(strict_types=1);

/**
 * AtletasController — CRUD de atletas con DataTables.
 */
class AtletasController extends Controller
{
    /** Listado principal */
    public function index(): void
    {
        $this->exigirLogin();
        /** @var Atleta $m */
        $m = $this->modelo('Atleta');
        $this->vista('atletas/index', [
            'titulo'  => 'Atletas',
            'atletas' => $m->obtenerTodosConRelaciones(),
        ]);
    }

    /** Formulario de creación / inserción */
    public function crear(): void
    {
        $this->exigirRol(['Administrador', 'Entrenador']);
        /** @var Atleta $m */
        $m = $this->modelo('Atleta');
        /** @var Club $cm */
        $cm = $this->modelo('Club');
        /** @var Categoria $catm */
        $catm = $this->modelo('Categoria');

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->validarCsrf();
            $datos = [
                'id_club'              => (int) ($_POST['id_club'] ?? 0),
                'id_categoria'         => $_POST['id_categoria'] !== '' ? (int) $_POST['id_categoria'] : null,
                'pnombre_atleta'       => trim($_POST['pnombre_atleta'] ?? ''),
                'snombre_atleta'       => trim($_POST['snombre_atleta'] ?? '') ?: null,
                'apellido_atleta'      => trim($_POST['apellido_atleta'] ?? ''),
                'sapellido_entrenador' => trim($_POST['sapellido_entrenador'] ?? '') ?: null,
                'cedula_atleta'        => trim($_POST['cedula_atleta'] ?? ''),
                'fechaNacimiento'      => $_POST['fechaNacimiento'] ?? null,
                'estado'               => $_POST['estado'] ?? 'activo',
                'nivel_experiencia'    => $_POST['nivel_experiencia'] ?? 'Novato',
            ];
            $m->insertar($datos);
            $this->redirigir('atletas');
            return;
        }

        $this->vista('atletas/crear', [
            'titulo'     => 'Registrar Atleta',
            'clubes'     => $cm->obtenerTodos(),
            'categorias' => $catm->obtenerTodos(),
            'csrf'       => $this->tokenCsrf(),
        ]);
    }

    /** Edición */
    public function editar(string $id = '0'): void
    {
        $this->exigirRol(['Administrador', 'Entrenador']);
        $id = (int) $id;
        /** @var Atleta $m */
        $m = $this->modelo('Atleta');
        $atleta = $m->obtenerPorId($id);
        if ($atleta === null) {
            $this->redirigir('atletas');
            return;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->validarCsrf();
            $datos = [
                'id_club'              => (int) ($_POST['id_club'] ?? 0),
                'id_categoria'         => $_POST['id_categoria'] !== '' ? (int) $_POST['id_categoria'] : null,
                'pnombre_atleta'       => trim($_POST['pnombre_atleta'] ?? ''),
                'snombre_atleta'       => trim($_POST['snombre_atleta'] ?? '') ?: null,
                'apellido_atleta'      => trim($_POST['apellido_atleta'] ?? ''),
                'sapellido_entrenador' => trim($_POST['sapellido_entrenador'] ?? '') ?: null,
                'cedula_atleta'        => trim($_POST['cedula_atleta'] ?? ''),
                'fechaNacimiento'      => $_POST['fechaNacimiento'] ?? null,
                'estado'               => $_POST['estado'] ?? 'activo',
                'nivel_experiencia'    => $_POST['nivel_experiencia'] ?? 'Novato',
            ];
            $m->actualizar($id, $datos);
            $this->redirigir('atletas');
            return;
        }

        /** @var Club $cm */
        $cm = $this->modelo('Club');
        /** @var Categoria $catm */
        $catm = $this->modelo('Categoria');

        $this->vista('atletas/editar', [
            'titulo'     => 'Editar Atleta',
            'atleta'     => $atleta,
            'clubes'     => $cm->obtenerTodos(),
            'categorias' => $catm->obtenerTodos(),
            'csrf'       => $this->tokenCsrf(),
        ]);
    }

    /** Detalle del atleta */
    public function ver(string $id = '0'): void
    {
        $this->exigirLogin();
        $id = (int) $id;
        /** @var Atleta $m */
        $m = $this->modelo('Atleta');
        /** @var Documento $dm */
        $dm = $this->modelo('Documento');
        $atleta = $m->obtenerPorId($id);
        if ($atleta === null) {
            $this->redirigir('atletas');
            return;
        }
        $this->vista('atletas/ver', [
            'titulo'      => 'Detalle del Atleta',
            'atleta'      => $atleta,
            'documentos'  => $dm->obtenerPorAtleta($id),
        ]);
    }

    /** Eliminación */
    public function eliminar(string $id = '0'): void
    {
        $this->exigirRol(['Administrador']);
        /** @var Atleta $m */
        $m = $this->modelo('Atleta');
        $m->eliminar((int) $id);
        $this->redirigir('atletas');
    }
}
