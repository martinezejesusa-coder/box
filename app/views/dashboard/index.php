<div class="kpi-grid">
    <div class="kpi-card">
        <div>
            <div class="kpi-label">Atletas Activos</div>
            <div class="kpi-valor"><?= (int) $atletas_activos ?></div>
        </div>
        <div class="kpi-icono"><i class="fa-solid fa-person-boxing"></i></div>
    </div>
    <div class="kpi-card dorado">
        <div>
            <div class="kpi-label">Combates del Mes</div>
            <div class="kpi-valor"><?= (int) $combates_mes ?></div>
        </div>
        <div class="kpi-icono"><i class="fa-solid fa-fire"></i></div>
    </div>
    <div class="kpi-card carbon">
        <div>
            <div class="kpi-label">Torneos Próximos</div>
            <div class="kpi-valor"><?= (int) $torneos_proximos ?></div>
        </div>
        <div class="kpi-icono"><i class="fa-solid fa-trophy"></i></div>
    </div>
    <div class="kpi-card gris">
        <div>
            <div class="kpi-label">Clubes Registrados</div>
            <div class="kpi-valor"><?= (int) $total_clubes ?></div>
        </div>
        <div class="kpi-icono"><i class="fa-solid fa-building-flag"></i></div>
    </div>
</div>

<div class="panel">
    <div class="panel-header">
        <h2 class="panel-titulo"><i class="fa-solid fa-bolt"></i> Bienvenido al sistema</h2>
    </div>
    <p class="mb-2">
        Desde este panel podrá administrar atletas, combates, torneos, clubes y entrenadores
        del Gimnasio de Boxeo <strong>Omar Catari</strong>.
    </p>
    <p class="text-muted mb-0">
        Utilice el menú lateral para acceder a cada módulo. Cada listado cuenta con búsqueda,
        ordenamiento, paginación y exportación a Excel, CSV y PDF.
    </p>
</div>
