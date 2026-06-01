<?php
$cb = $combate ?? null;
$accion = $cb ? URL_BASE . '/combates/editar/' . (int) $cb->id_combate : URL_BASE . '/combates/crear';
$nombreAtleta = function($a) {
    return trim($a->pnombre_atleta . ' ' . ($a->snombre_atleta ?? '') . ' ' . $a->apellido_atleta);
};
?>
<div class="panel">
    <div class="panel-header">
        <h2 class="panel-titulo"><i class="fa-solid fa-fire"></i> <?= $cb ? 'Editar' : 'Registrar' ?> Combate</h2>
        <a href="<?= URL_BASE ?>/combates" class="btn btn-oscuro"><i class="fa-solid fa-arrow-left"></i> Volver</a>
    </div>
    <form method="post" action="<?= $accion ?>">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf) ?>">
        <div class="row g-3">
            <div class="col-md-4"><label class="form-label">Fecha *</label>
                <input name="fecha" type="date" class="form-control" required value="<?= htmlspecialchars($cb->fecha ?? date('Y-m-d')) ?>"></div>
            <div class="col-md-4"><label class="form-label">Torneo</label>
                <select name="id_torneo" class="form-select">
                    <option value="">— Sin torneo —</option>
                    <?php foreach ($torneos as $t): ?>
                        <option value="<?= (int) $t->id_torneo ?>" <?= $cb && (int) ($cb->id_torneo ?? 0) === (int) $t->id_torneo ? 'selected' : '' ?>>
                            <?= htmlspecialchars($t->nombre) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-2"><label class="form-label">Ronda</label>
                <input name="ronda" type="number" min="1" class="form-control" value="<?= (int) ($cb->ronda ?? 1) ?>"></div>
            <div class="col-md-2"><label class="form-label">Modalidad</label>
                <input name="modalidad" class="form-control" value="<?= htmlspecialchars($cb->modalidad ?? '') ?>"></div>

            <div class="col-md-5"><label class="form-label">Atleta Local *</label>
                <select name="id_atleta_local" class="form-select" required>
                    <option value="">— Seleccione —</option>
                    <?php foreach ($atletas as $a): ?>
                        <option value="<?= (int) $a->id_atleta ?>" <?= $cb && (int) $cb->id_atleta_local === (int) $a->id_atleta ? 'selected' : '' ?>>
                            <?= htmlspecialchars($nombreAtleta($a)) ?> (<?= htmlspecialchars($a->cedula_atleta) ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-2 text-center align-self-end"><h3 class="text-danger m-0">VS</h3></div>
            <div class="col-md-5"><label class="form-label">Atleta Visitante *</label>
                <select name="id_atleta_visitante" class="form-select" required>
                    <option value="">— Seleccione —</option>
                    <?php foreach ($atletas as $a): ?>
                        <option value="<?= (int) $a->id_atleta ?>" <?= $cb && (int) $cb->id_atleta_visitante === (int) $a->id_atleta ? 'selected' : '' ?>>
                            <?= htmlspecialchars($nombreAtleta($a)) ?> (<?= htmlspecialchars($a->cedula_atleta) ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="col-md-4"><label class="form-label">Resultado</label>
                <select name="resultado" class="form-select">
                    <?php foreach (['Pendiente','Gana Local','Gana Visitante','Empate'] as $r): ?>
                        <option <?= ($cb->resultado ?? 'Pendiente') === $r ? 'selected' : '' ?>><?= $r ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>
        <div class="mt-4"><button class="btn btn-deportivo"><i class="fa-solid fa-floppy-disk"></i> Guardar</button></div>
    </form>
</div>
