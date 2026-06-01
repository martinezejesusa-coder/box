<div class="panel">
    <div class="panel-header">
        <h2 class="panel-titulo"><i class="fa-solid fa-pen-to-square"></i> Editar Atleta</h2>
        <a href="<?= URL_BASE ?>/atletas" class="btn btn-oscuro"><i class="fa-solid fa-arrow-left"></i> Volver</a>
    </div>

    <form method="post" action="<?= URL_BASE ?>/atletas/editar/<?= (int) $atleta->id_atleta ?>">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf) ?>">
        <div class="row g-3">
            <div class="col-md-3">
                <label class="form-label">Cédula *</label>
                <input name="cedula_atleta" class="form-control" value="<?= htmlspecialchars($atleta->cedula_atleta) ?>" required>
            </div>
            <div class="col-md-3">
                <label class="form-label">Primer Nombre *</label>
                <input name="pnombre_atleta" class="form-control" value="<?= htmlspecialchars($atleta->pnombre_atleta) ?>" required>
            </div>
            <div class="col-md-3">
                <label class="form-label">Segundo Nombre</label>
                <input name="snombre_atleta" class="form-control" value="<?= htmlspecialchars($atleta->snombre_atleta ?? '') ?>">
            </div>
            <div class="col-md-3">
                <label class="form-label">Apellido *</label>
                <input name="apellido_atleta" class="form-control" value="<?= htmlspecialchars($atleta->apellido_atleta) ?>" required>
            </div>
            <div class="col-md-3">
                <label class="form-label">Segundo Apellido</label>
                <input name="sapellido_entrenador" class="form-control" value="<?= htmlspecialchars($atleta->sapellido_entrenador ?? '') ?>">
            </div>
            <div class="col-md-3">
                <label class="form-label">Fecha de Nacimiento *</label>
                <input name="fechaNacimiento" type="date" class="form-control" value="<?= htmlspecialchars($atleta->fechaNacimiento) ?>" required>
            </div>
            <div class="col-md-3">
                <label class="form-label">Club *</label>
                <select name="id_club" class="form-select" required>
                    <?php foreach ($clubes as $c): ?>
                        <option value="<?= (int) $c->id_club ?>" <?= (int) $c->id_club === (int) $atleta->id_club ? 'selected' : '' ?>>
                            <?= htmlspecialchars($c->nombre_club) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">Categoría</label>
                <select name="id_categoria" class="form-select">
                    <option value="">— Sin asignar —</option>
                    <?php foreach ($categorias as $cat): ?>
                        <option value="<?= (int) $cat->id ?>" <?= (int) $cat->id === (int) ($atleta->id_categoria ?? 0) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($cat->categoria) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">Estado</label>
                <select name="estado" class="form-select">
                    <?php foreach (['activo','inactivo'] as $e): ?>
                        <option value="<?= $e ?>" <?= $atleta->estado === $e ? 'selected' : '' ?>><?= ucfirst($e) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">Nivel de Experiencia</label>
                <select name="nivel_experiencia" class="form-select">
                    <?php foreach (['Novato','Intermedio','Avanzado','Elite'] as $n): ?>
                        <option <?= ($atleta->nivel_experiencia ?? '') === $n ? 'selected' : '' ?>><?= $n ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>

        <div class="mt-4">
            <button type="submit" class="btn btn-deportivo"><i class="fa-solid fa-floppy-disk"></i> Actualizar</button>
        </div>
    </form>
</div>
