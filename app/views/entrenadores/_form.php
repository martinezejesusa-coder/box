<?php
// Vista reutilizada para crear/editar entrenador.
$e = $entrenador ?? null;
$accion = $e ? URL_BASE . '/entrenadores/editar/' . (int) $e->id_entrenador : URL_BASE . '/entrenadores/crear';
?>
<div class="panel">
    <div class="panel-header">
        <h2 class="panel-titulo"><i class="fa-solid fa-whistle"></i> <?= $e ? 'Editar' : 'Registrar' ?> Entrenador</h2>
        <a href="<?= URL_BASE ?>/entrenadores" class="btn btn-oscuro"><i class="fa-solid fa-arrow-left"></i> Volver</a>
    </div>
    <form method="post" action="<?= $accion ?>">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf) ?>">
        <div class="row g-3">
            <div class="col-md-3"><label class="form-label">Cédula *</label>
                <input name="cedula_entrenador" class="form-control" required value="<?= htmlspecialchars($e->cedula_entrenador ?? '') ?>"></div>
            <div class="col-md-3"><label class="form-label">Primer Nombre *</label>
                <input name="nombre_entrenador" class="form-control" required value="<?= htmlspecialchars($e->nombre_entrenador ?? '') ?>"></div>
            <div class="col-md-3"><label class="form-label">Segundo Nombre</label>
                <input name="snombre_entrenador" class="form-control" value="<?= htmlspecialchars($e->snombre_entrenador ?? '') ?>"></div>
            <div class="col-md-3"><label class="form-label">Apellido *</label>
                <input name="apellido_entrenador" class="form-control" required value="<?= htmlspecialchars($e->apellido_entrenador ?? '') ?>"></div>
            <div class="col-md-3"><label class="form-label">Segundo Apellido</label>
                <input name="sapellido_entrenador" class="form-control" value="<?= htmlspecialchars($e->sapellido_entrenador ?? '') ?>"></div>
            <div class="col-md-3"><label class="form-label">Teléfono</label>
                <input name="telefono" class="form-control" value="<?= htmlspecialchars($e->telefono ?? '') ?>"></div>
            <div class="col-md-6"><label class="form-label">Correo</label>
                <input name="correo" type="email" class="form-control" value="<?= htmlspecialchars($e->correo ?? '') ?>"></div>
        </div>
        <div class="mt-4"><button class="btn btn-deportivo"><i class="fa-solid fa-floppy-disk"></i> Guardar</button></div>
    </form>
</div>
