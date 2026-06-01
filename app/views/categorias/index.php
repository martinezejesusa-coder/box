<div class="panel">
    <div class="panel-header">
        <h2 class="panel-titulo"><i class="fa-solid fa-weight-scale"></i> Categorías</h2>
        <a href="<?= URL_BASE ?>/categorias/crear" class="btn btn-deportivo"><i class="fa-solid fa-plus"></i> Nueva</a>
    </div>
    <div class="table-responsive">
        <table class="table table-striped table-hover tabla-datos w-100">
            <thead><tr><th>ID</th><th>Categoría</th><th>Acciones</th></tr></thead>
            <tbody>
            <?php foreach ($categorias as $c): ?>
                <tr>
                    <td><?= (int) $c->id ?></td>
                    <td><?= htmlspecialchars($c->categoria) ?></td>
                    <td class="acciones">
                        <a class="editar" href="<?= URL_BASE ?>/categorias/editar/<?= (int) $c->id ?>"><i class="fa-solid fa-pen"></i></a>
                        <?php if (($_SESSION['usuario_rol'] ?? '') === 'Administrador'): ?>
                        <a class="borrar" href="#" onclick="return confirmarEliminar('<?= URL_BASE ?>/categorias/eliminar/<?= (int) $c->id ?>')"><i class="fa-solid fa-trash"></i></a>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
