<div class="panel">
    <div class="panel-header">
        <h2 class="panel-titulo"><i class="fa-solid fa-id-card"></i> Ficha del Atleta</h2>
        <a href="<?= URL_BASE ?>/atletas" class="btn btn-oscuro"><i class="fa-solid fa-arrow-left"></i> Volver</a>
    </div>

    <div class="row g-3">
        <div class="col-md-6">
            <p><strong>Cédula:</strong> <?= htmlspecialchars($atleta->cedula_atleta) ?></p>
            <p><strong>Nombre completo:</strong>
                <?= htmlspecialchars(trim($atleta->pnombre_atleta . ' ' . ($atleta->snombre_atleta ?? '') . ' ' . $atleta->apellido_atleta . ' ' . ($atleta->sapellido_entrenador ?? ''))) ?>
            </p>
            <p><strong>Fecha de nacimiento:</strong> <?= htmlspecialchars($atleta->fechaNacimiento) ?></p>
            <p><strong>Estado:</strong>
                <span class="badge-estado badge-<?= $atleta->estado === 'activo' ? 'activo' : 'inactivo' ?>">
                    <?= htmlspecialchars($atleta->estado) ?>
                </span>
            </p>
            <p><strong>Nivel de experiencia:</strong> <?= htmlspecialchars($atleta->nivel_experiencia ?? '—') ?></p>
        </div>
        <div class="col-md-6">
            <div class="kpi-grid">
                <div class="kpi-card">
                    <div><div class="kpi-label">Combates</div><div class="kpi-valor"><?= (int) $atleta->total_combates ?></div></div>
                    <div class="kpi-icono"><i class="fa-solid fa-fire"></i></div>
                </div>
                <div class="kpi-card dorado">
                    <div><div class="kpi-label">Victorias</div><div class="kpi-valor"><?= (int) $atleta->victorias ?></div></div>
                    <div class="kpi-icono"><i class="fa-solid fa-medal"></i></div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="panel">
    <div class="panel-header">
        <h2 class="panel-titulo"><i class="fa-solid fa-folder-open"></i> Documentos</h2>
    </div>
    <?php if (empty($documentos)): ?>
        <p class="text-muted mb-0">No hay documentos cargados para este atleta.</p>
    <?php else: ?>
        <table class="table table-striped">
            <thead><tr><th>Tipo</th><th>Archivo</th><th>Fecha</th></tr></thead>
            <tbody>
            <?php foreach ($documentos as $d): ?>
                <tr>
                    <td><?= htmlspecialchars($d->tipo_documento) ?></td>
                    <td><?= htmlspecialchars($d->ruta_archivo) ?></td>
                    <td><?= htmlspecialchars($d->fecha_subida) ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>
