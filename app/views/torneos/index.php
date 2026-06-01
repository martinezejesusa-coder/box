<div class="panel">
    <div class="panel-header">
        <h2 class="panel-titulo"><i class="fa-solid fa-trophy"></i> Listado de Torneos</h2>
        <a href="<?= URL_BASE ?>/torneos/crear" class="btn btn-deportivo"><i class="fa-solid fa-plus"></i> Nuevo</a>
    </div>
    <div class="table-responsive">
        <table class="table table-striped table-hover tabla-datos w-100">
            <thead><tr><th>ID</th><th>Nombre</th><th>Inicio</th><th>Fin</th><th>Sede</th><th>Estado</th><th>Acciones</th></tr></thead>
            <tbody>
            <?php foreach ($torneos as $t):
                $cls = ['proximo'=>'badge-pendiente','en_curso'=>'badge-activo','finalizado'=>'badge-inactivo'][$t->estado] ?? 'badge-inactivo';
            ?>
                <tr>
                    <td><?= (int) $t->id_torneo ?></td>
                    <td><?= htmlspecialchars($t->nombre) ?></td>
                    <td><?= htmlspecialchars($t->fecha_inicio ?? '—') ?></td>
                    <td><?= htmlspecialchars($t->fecha_fin ?? '—') ?></td>
                    <td><?= htmlspecialchars($t->sede ?? '—') ?></td>
                    <td><span class="badge-estado <?= $cls ?>"><?= htmlspecialchars($t->estado) ?></span></td>
                    <td class="acciones">
                        <a class="editar" href="<?= URL_BASE ?>/torneos/editar/<?= (int) $t->id_torneo ?>"><i class="fa-solid fa-pen"></i></a>
                        <?php if (($_SESSION['usuario_rol'] ?? '') === 'Administrador'): ?>
                        <a class="borrar" href="#" onclick="return confirmarEliminar('<?= URL_BASE ?>/torneos/eliminar/<?= (int) $t->id_torneo ?>')"><i class="fa-solid fa-trash"></i></a>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
