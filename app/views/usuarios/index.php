<div class="panel">
    <div class="panel-header">
        <h2 class="panel-titulo"><i class="fa-solid fa-users-gear"></i> Usuarios del Sistema</h2>
        <a href="<?= URL_BASE ?>/usuarios/crear" class="btn btn-deportivo"><i class="fa-solid fa-plus"></i> Nuevo</a>
    </div>
    <div class="table-responsive">
        <table class="table table-striped table-hover tabla-datos w-100">
            <thead><tr><th>ID</th><th>Usuario</th><th>Rol</th><th>Activo</th><th>Acciones</th></tr></thead>
            <tbody>
            <?php foreach ($usuarios as $u): ?>
                <tr>
                    <td><?= (int) $u->id ?></td>
                    <td><?= htmlspecialchars($u->username) ?></td>
                    <td><span class="badge-estado badge-pendiente"><?= htmlspecialchars($u->rol) ?></span></td>
                    <td>
                        <span class="badge-estado badge-<?= (int) $u->activo === 1 ? 'activo' : 'inactivo' ?>">
                            <?= (int) $u->activo === 1 ? 'Sí' : 'No' ?>
                        </span>
                    </td>
                    <td class="acciones">
                        <a class="editar" href="<?= URL_BASE ?>/usuarios/editar/<?= (int) $u->id ?>"><i class="fa-solid fa-pen"></i></a>
                        <a class="borrar" href="#" onclick="return confirmarEliminar('<?= URL_BASE ?>/usuarios/eliminar/<?= (int) $u->id ?>')"><i class="fa-solid fa-trash"></i></a>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
