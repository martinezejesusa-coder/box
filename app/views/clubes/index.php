<div class="panel">
    <div class="panel-header">
        <h2 class="panel-titulo"><i class="fa-solid fa-building-flag"></i> Listado de Clubes</h2>
        <a href="<?= URL_BASE ?>/clubes/crear" class="btn btn-deportivo"><i class="fa-solid fa-plus"></i> Nuevo</a>
    </div>
    <div class="table-responsive">
        <table class="table table-striped table-hover tabla-datos w-100">
            <thead><tr><th>ID</th><th>Nombre</th><th>Entrenador</th><th>Ubicación</th><th>Teléfono</th><th>Acciones</th></tr></thead>
            <tbody>
            <?php foreach ($clubes as $c): ?>
                <tr>
                    <td><?= (int) $c->id_club ?></td>
                    <td><?= htmlspecialchars($c->nombre_club) ?></td>
                    <td><?= htmlspecialchars($c->entrenador ?? '—') ?></td>
                    <td><?= htmlspecialchars($c->ubicacion ?? '—') ?></td>
                    <td><?= htmlspecialchars($c->telefono ?? '—') ?></td>
                    <td class="acciones">
                        <a class="editar" href="<?= URL_BASE ?>/clubes/editar/<?= (int) $c->id_club ?>"><i class="fa-solid fa-pen"></i></a>
                        <?php if (($_SESSION['usuario_rol'] ?? '') === 'Administrador'): ?>
                        <a class="borrar" href="#" onclick="return confirmarEliminar('<?= URL_BASE ?>/clubes/eliminar/<?= (int) $c->id_club ?>')"><i class="fa-solid fa-trash"></i></a>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
