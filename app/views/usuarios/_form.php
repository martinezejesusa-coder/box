<?php
$u = $usuario ?? null;
$accion = $u ? URL_BASE . '/usuarios/editar/' . (int) $u->id : URL_BASE . '/usuarios/crear';
?>
<div class="panel">
    <div class="panel-header">
        <h2 class="panel-titulo"><i class="fa-solid fa-users-gear"></i> <?= $u ? 'Editar' : 'Registrar' ?> Usuario</h2>
        <a href="<?= URL_BASE ?>/usuarios" class="btn btn-oscuro"><i class="fa-solid fa-arrow-left"></i> Volver</a>
    </div>
    <form method="post" action="<?= $accion ?>">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf) ?>">
        <div class="row g-3">
            <div class="col-md-4"><label class="form-label">Usuario *</label>
                <input name="username" class="form-control" required value="<?= htmlspecialchars($u->username ?? '') ?>"></div>
            <div class="col-md-4"><label class="form-label">Contraseña <?= $u ? '(dejar vacío para no cambiar)' : '*' ?></label>
                <input name="password" type="password" class="form-control" <?= $u ? '' : 'required' ?>></div>
            <div class="col-md-3"><label class="form-label">Rol *</label>
                <select name="rol" class="form-select" required>
                    <?php foreach (['Administrador','Entrenador','Consulta'] as $r): ?>
                        <option <?= ($u->rol ?? '') === $r ? 'selected' : '' ?>><?= $r ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-1 d-flex align-items-end">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="activo" id="activo" <?= !$u || (int) $u->activo === 1 ? 'checked' : '' ?>>
                    <label class="form-check-label" for="activo">Activo</label>
                </div>
            </div>
        </div>
        <div class="mt-4"><button class="btn btn-deportivo"><i class="fa-solid fa-floppy-disk"></i> Guardar</button></div>
    </form>
</div>
