<div class="panel">
    <div class="panel-header">
        <h2 class="panel-titulo"><i class="fa-solid fa-user-plus"></i> Registrar Atleta</h2>
        <a href="<?= URL_BASE ?>/atletas" class="btn btn-oscuro"><i class="fa-solid fa-arrow-left"></i> Volver</a>
    </div>

    <form method="post" action="<?= URL_BASE ?>/atletas/crear">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf) ?>">
        <div class="row g-3">
            <div class="col-md-3">
                <label class="form-label">Cédula *</label>
                <input name="cedula_atleta" class="form-control" required>
            </div>
            <div class="col-md-3">
                <label class="form-label">Primer Nombre *</label>
                <input name="pnombre_atleta" class="form-control" required>
            </div>
            <div class="col-md-3">
                <label class="form-label">Segundo Nombre</label>
                <input name="snombre_atleta" class="form-control">
            </div>
            <div class="col-md-3">
                <label class="form-label">Apellido *</label>
                <input name="apellido_atleta" class="form-control" required>
            </div>
            <div class="col-md-3">
                <label class="form-label">Segundo Apellido</label>
                <input name="sapellido_entrenador" class="form-control">
            </div>
            <div class="col-md-3">
                <label class="form-label">Fecha de Nacimiento *</label>
                <input name="fechaNacimiento" type="date" class="form-control" required>
            </div>
            <div class="col-md-3">
                <label class="form-label">Club *</label>
                <select name="id_club" class="form-select" required>
                    <option value="">— Seleccione —</option>
                    <?php foreach ($clubes as $c): ?>
                        <option value="<?= (int) $c->id_club ?>"><?= htmlspecialchars($c->nombre_club) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">Categoría</label>
                <select name="id_categoria" class="form-select">
                    <option value="">— Sin asignar —</option>
                    <?php foreach ($categorias as $cat): ?>
                        <option value="<?= (int) $cat->id ?>"><?= htmlspecialchars($cat->categoria) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">Estado</label>
                <select name="estado" class="form-select">
                    <option value="activo">Activo</option>
                    <option value="inactivo">Inactivo</option>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">Nivel de Experiencia</label>
                <select name="nivel_experiencia" class="form-select">
                    <option>Novato</option>
                    <option>Intermedio</option>
                    <option>Avanzado</option>
                    <option>Elite</option>
                </select>
            </div>
        </div>

        <div class="mt-4">
            <button type="submit" class="btn btn-deportivo"><i class="fa-solid fa-floppy-disk"></i> Guardar</button>
        </div>
    </form>
</div>
