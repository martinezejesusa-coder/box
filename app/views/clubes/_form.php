<?php
$c = $club ?? null;
$accion = $c ? URL_BASE . '/clubes/editar/' . (int) $c->id_club : URL_BASE . '/clubes/crear';
?>
<div class="panel">
    <div class="panel-header">
        <h2 class="panel-titulo"><i class="fa-solid fa-building-flag"></i> <?= $c ? 'Editar' : 'Registrar' ?> Club</h2>
        <a href="<?= URL_BASE ?>/clubes" class="btn btn-oscuro"><i class="fa-solid fa-arrow-left"></i> Volver</a>
    </div>
    <form method="post" action="<?= $accion ?>">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf) ?>">
        <div class="row g-3">
            <div class="col-md-6"><label class="form-label">Nombre del Club *</label>
                <input name="nombre_club" class="form-control" required value="<?= htmlspecialchars($c->nombre_club ?? '') ?>"></div>
            <div class="col-md-6"><label class="form-label">Entrenador</label>
                <select name="id_entrenador" class="form-select">
                    <option value="">— Sin asignar —</option>
                    <?php foreach ($entrenadores as $e): ?>
                        <option value="<?= (int) $e->id_entrenador ?>" <?= $c && (int) ($c->id_entrenador ?? 0) === (int) $e->id_entrenador ? 'selected' : '' ?>>
                            <?= htmlspecialchars($e->nombre_entrenador . ' ' . $e->apellido_entrenador) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-6"><label class="form-label">Ubicación</label>
                <input name="ubicacion" class="form-control" value="<?= htmlspecialchars($c->ubicacion ?? '') ?>"></div>
            <div class="col-md-3"><label class="form-label">Teléfono</label>
                <input name="telefono" class="form-control" value="<?= htmlspecialchars($c->telefono ?? '') ?>"></div>
            <div class="col-md-3"><label class="form-label">Correo</label>
                <input name="correo" type="email" class="form-control" value="<?= htmlspecialchars($c->correo ?? '') ?>"></div>
            <div class="col-md-6"><label class="form-label">Logo (ruta del archivo)</label>
                <input name="logo" class="form-control" value="<?= htmlspecialchars($c->logo ?? '') ?>"></div>
        </div>
        <div class="mt-4"><button class="btn btn-deportivo"><i class="fa-solid fa-floppy-disk"></i> Guardar</button></div>
    </form>
</div>
