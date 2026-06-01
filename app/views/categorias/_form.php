<?php
$cat = $categoria ?? null;
$accion = $cat ? URL_BASE . '/categorias/editar/' . (int) $cat->id : URL_BASE . '/categorias/crear';
?>
<div class="panel">
    <div class="panel-header">
        <h2 class="panel-titulo"><i class="fa-solid fa-weight-scale"></i> <?= $cat ? 'Editar' : 'Registrar' ?> Categoría</h2>
        <a href="<?= URL_BASE ?>/categorias" class="btn btn-oscuro"><i class="fa-solid fa-arrow-left"></i> Volver</a>
    </div>
    <form method="post" action="<?= $accion ?>">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf) ?>">
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Categoría *</label>
                <input name="categoria" class="form-control" required value="<?= htmlspecialchars($cat->categoria ?? '') ?>">
            </div>
        </div>
        <div class="mt-4"><button class="btn btn-deportivo"><i class="fa-solid fa-floppy-disk"></i> Guardar</button></div>
    </form>
</div>
