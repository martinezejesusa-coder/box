<div class="panel">
    <div class="panel-header">
        <h2 class="panel-titulo"><i class="fa-solid fa-fire"></i> Listado de Combates</h2>
        <a href="<?= URL_BASE ?>/combates/crear" class="btn btn-deportivo"><i class="fa-solid fa-plus"></i> Nuevo</a>
    </div>
    <div class="table-responsive">
        <table class="table table-striped table-hover tabla-datos w-100">
            <thead><tr><th>ID</th><th>Fecha</th><th>Torneo</th><th>Local</th><th>vs</th><th>Visitante</th><th>Ronda</th><th>Modalidad</th><th>Resultado</th><th>Acciones</th></tr></thead>
            <tbody>
            <?php foreach ($combates as $cb):
                $r = strtolower($cb->resultado ?? '');
                $cls = str_contains($r,'pend') ? 'badge-pendiente' : (str_contains($r,'empate') ? 'badge-empate' : 'badge-activo');
            ?>
                <tr>
                    <td><?= (int) $cb->id_combate ?></td>
                    <td><?= htmlspecialchars($cb->fecha) ?></td>
                    <td><?= htmlspecialchars($cb->nombre_torneo ?? '—') ?></td>
                    <td><strong><?= htmlspecialchars($cb->atleta_local) ?></strong></td>
                    <td class="text-center text-danger fw-bold">VS</td>
                    <td><strong><?= htmlspecialchars($cb->atleta_visitante) ?></strong></td>
                    <td class="text-center"><?= (int) $cb->ronda ?></td>
                    <td><?= htmlspecialchars($cb->modalidad ?? '—') ?></td>
                    <td><span class="badge-estado <?= $cls ?>"><?= htmlspecialchars($cb->resultado) ?></span></td>
                    <td class="acciones">
                        <a class="editar" href="<?= URL_BASE ?>/combates/editar/<?= (int) $cb->id_combate ?>"><i class="fa-solid fa-pen"></i></a>
                        <?php if (($_SESSION['usuario_rol'] ?? '') === 'Administrador'): ?>
                        <a class="borrar" href="#" onclick="return confirmarEliminar('<?= URL_BASE ?>/combates/eliminar/<?= (int) $cb->id_combate ?>')"><i class="fa-solid fa-trash"></i></a>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
