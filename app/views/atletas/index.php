<div class="panel">
    <div class="panel-header">
        <h2 class="panel-titulo"><i class="fa-solid fa-person-boxing"></i> Listado de Atletas</h2>
        <a href="<?= URL_BASE ?>/atletas/crear" class="btn btn-deportivo">
            <i class="fa-solid fa-plus"></i> Nuevo Atleta
        </a>
    </div>

    <div class="table-responsive">
        <table class="table table-striped table-hover tabla-datos w-100">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Cédula</th>
                    <th>Nombre</th>
                    <th>Club</th>
                    <th>Categoría</th>
                    <th>Récord (V-D-E)</th>
                    <th>Nivel</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($atletas as $a): ?>
                <tr>
                    <td><?= (int) $a->id_atleta ?></td>
                    <td><?= htmlspecialchars($a->cedula_atleta) ?></td>
                    <td><?= htmlspecialchars(trim($a->pnombre_atleta . ' ' . ($a->snombre_atleta ?? '') . ' ' . $a->apellido_atleta)) ?></td>
                    <td><?= htmlspecialchars($a->nombre_club ?? '—') ?></td>
                    <td><?= htmlspecialchars($a->nombre_categoria ?? '—') ?></td>
                    <td>
                        <span class="badge bg-success"><?= (int) $a->victorias ?></span>
                        <span class="badge bg-danger"><?= (int) $a->derrotas ?></span>
                        <span class="badge bg-secondary"><?= (int) $a->empates ?></span>
                    </td>
                    <td><?= htmlspecialchars($a->nivel_experiencia ?? 'Novato') ?></td>
                    <td>
                        <span class="badge-estado badge-<?= $a->estado === 'activo' ? 'activo' : 'inactivo' ?>">
                            <?= htmlspecialchars($a->estado) ?>
                        </span>
                    </td>
                    <td class="acciones">
                        <a class="ver"    href="<?= URL_BASE ?>/atletas/ver/<?= (int) $a->id_atleta ?>" title="Ver"><i class="fa-solid fa-eye"></i></a>
                        <a class="editar" href="<?= URL_BASE ?>/atletas/editar/<?= (int) $a->id_atleta ?>" title="Editar"><i class="fa-solid fa-pen"></i></a>
                        <?php if (($_SESSION['usuario_rol'] ?? '') === 'Administrador'): ?>
                        <a class="borrar" href="#" onclick="return confirmarEliminar('<?= URL_BASE ?>/atletas/eliminar/<?= (int) $a->id_atleta ?>')" title="Eliminar"><i class="fa-solid fa-trash"></i></a>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
