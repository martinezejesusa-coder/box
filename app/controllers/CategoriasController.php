<?php
declare(strict_types=1);

/**
 * CategoriasController — CRUD de categorías con DataTables.
 */
class CategoriasController extends Controller
{
    public function index(): void
    {
        $this->exigirLogin();
        $m = $this->modelo('Categoria');
        $this->vista('categorias/index', [
            'titulo'     => 'Categorías',
            'categorias' => $m->obtenerTodos(),
        ]);
    }

    public function crear(): void
    {
        $this->exigirRol(['Administrador']);
        $m = $this->modelo('Categoria');
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->validarCsrf();
            $m->insertar(['categoria' => trim($_POST['categoria'] ?? '')]);
            $this->redirigir('categorias');
            return;
        }
        $this->vista('categorias/crear', [
            'titulo' => 'Registrar Categoría',
            'csrf'   => $this->tokenCsrf(),
        ]);
    }

    public function editar(string $id = '0'): void
    {
        $this->exigirRol(['Administrador']);
        $id = (int) $id;
        $m = $this->modelo('Categoria');
        $categoria = $m->obtenerPorId($id);
        if ($categoria === null) {
            $this->redirigir('categorias');
            return;
        }
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->validarCsrf();
            $m->actualizar($id, ['categoria' => trim($_POST['categoria'] ?? '')]);
            $this->redirigir('categorias');
            return;
        }
        $this->vista('categorias/editar', [
            'titulo'    => 'Editar Categoría',
            'categoria' => $categoria,
            'csrf'      => $this->tokenCsrf(),
        ]);
    }

    public function eliminar(string $id = '0'): void
    {
        $this->exigirRol(['Administrador']);
        $this->modelo('Categoria')->eliminar((int) $id);
        $this->redirigir('categorias');
    }
}
