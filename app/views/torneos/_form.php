<?php
$t = $torneo ?? null;
$accion = $t ? URL_BASE . '/torneos/editar/' . (int) $t->id_torneo : URL_BASE . '/torneos/crear';
?>
<div class="panel">
    <div class="panel-header">
        <h2 class="panel-titulo"><i class="fa-solid fa-trophy"></i> <?= $t ? 'Editar' : 'Registrar' ?> Torneo</h2>
        <a href="<?= URL_BASE ?>/torneos" class="btn btn-oscuro"><i class="fa-solid fa-arrow-left"></i> Volver</a>
    </div>
    <form method="post" action="<?= $accion ?>">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf) ?>">
        <div class="row g-3">
            <div class="col-md-6"><label class="form-label">Nombre *</label>
                <input name="nombre" class="form-control" required value="<?= htmlspecialchars($t->nombre ?? '') ?>"></div>
            <div class="col-md-3"><label class="form-label">Fecha Inicio</label>
                <input name="fecha_inicio" type="date" class="form-control" value="<?= htmlspecialchars($t->fecha_inicio ?? '') ?>"></div>
            <div class="col-md-3"><label class="form-label">Fecha Fin</label>
                <input name="fecha_fin" type="date" class="form-control" value="<?= htmlspecialchars($t->fecha_fin ?? '') ?>"></div>
            <div class="col-md-6"><label class="form-label">Sede</label>
                <input name="sede" class="form-control" value="<?= htmlspecialchars($t->sede ?? '') ?>"></div>
            <div class="col-md-3"><label class="form-label">Estado</label>
                <select name="estado" class="form-select">
                    <?php foreach (['proximo','en_curso','finalizado','cancelado'] as $e): ?>
                        <option value="<?= $e ?>" <?= ($t->estado ?? 'proximo') === $e ? 'selected' : '' ?>><?= $e ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>
        <div class="mt-4"><button class="btn btn-deportivo"><i class="fa-solid fa-floppy-disk"></i> Guardar</button></div>
    </form>
</div>
