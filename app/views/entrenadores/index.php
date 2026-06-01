<div class="panel">
    <div class="panel-header">
        <h2 class="panel-titulo"><i class="fa-solid fa-whistle"></i> Listado de Entrenadores</h2>
        <a href="<?= URL_BASE ?>/entrenadores/crear" class="btn btn-deportivo"><i class="fa-solid fa-plus"></i> Nuevo</a>
    </div>
    <div class="table-responsive">
        <table class="table table-striped table-hover tabla-datos w-100">
            <thead>
                <tr><th>ID</th><th>Cédula</th><th>Nombre</th><th>Teléfono</th><th>Correo</th><th>Acciones</th></tr>
            </thead>
            <tbody>
            <?php foreach ($entrenadores as $e): ?>
                <tr>
                    <td><?= (int) $e->id_entrenador ?></td>
                    <td><?= htmlspecialchars($e->cedula_entrenador) ?></td>
                    <td><?= htmlspecialchars(trim($e->nombre_entrenador . ' ' . ($e->snombre_entrenador ?? '') . ' ' . $e->apellido_entrenador)) ?></td>
                    <td><?= htmlspecialchars($e->telefono ?? '—') ?></td>
                    <td><?= htmlspecialchars($e->correo ?? '—') ?></td>
                    <td class="acciones">
                        <a class="editar" href="<?= URL_BASE ?>/entrenadores/editar/<?= (int) $e->id_entrenador ?>"><i class="fa-solid fa-pen"></i></a>
                        <?php if (($_SESSION['usuario_rol'] ?? '') === 'Administrador'): ?>
                        <a class="borrar" href="#" onclick="return confirmarEliminar('<?= URL_BASE ?>/entrenadores/eliminar/<?= (int) $e->id_entrenador ?>')"><i class="fa-solid fa-trash"></i></a>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
