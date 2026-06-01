<?php
/**
 * Layout: encabezado común para todas las vistas autenticadas.
 * Incluye Bootstrap 5, DataTables BS5, Font Awesome y la barra
 * lateral del sistema.
 */
$ruta = $_GET['url'] ?? '';
$seccion = explode('/', $ruta)[0] ?? '';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($titulo ?? 'Gimnasio Omar Catari') ?> | Boxeo Omar Catari</title>

    <!-- Fuentes deportivas -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Bootstrap 5 -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <!-- DataTables + extensiones -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.2/css/buttons.bootstrap5.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.bootstrap5.min.css">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <!-- Estilos personalizados -->
    <link rel="stylesheet" href="<?= URL_BASE ?>/css/estilo.css">
</head>
<body>

<div class="layout-wrapper">

    <!-- =================== SIDEBAR =================== -->
    <aside class="sidebar">
        <div class="sidebar-brand">
            <i class="fa-solid fa-hand-fist"></i>
            <div>
                <span class="brand-titulo">OMAR CATARI</span>
                <span class="brand-sub">Gimnasio de Boxeo</span>
            </div>
        </div>

        <nav class="sidebar-nav">
            <a href="<?= URL_BASE ?>/dashboard" class="<?= $seccion === 'dashboard' || $seccion === '' ? 'activo' : '' ?>">
                <i class="fa-solid fa-gauge-high"></i> <span>Panel</span>
            </a>
            <a href="<?= URL_BASE ?>/atletas" class="<?= $seccion === 'atletas' ? 'activo' : '' ?>">
                <i class="fa-solid fa-person-boxing"></i> <span>Atletas</span>
            </a>
            <a href="<?= URL_BASE ?>/combates" class="<?= $seccion === 'combates' ? 'activo' : '' ?>">
                <i class="fa-solid fa-fire"></i> <span>Combates</span>
            </a>
            <a href="<?= URL_BASE ?>/torneos" class="<?= $seccion === 'torneos' ? 'activo' : '' ?>">
                <i class="fa-solid fa-trophy"></i> <span>Torneos</span>
            </a>
            <a href="<?= URL_BASE ?>/entrenadores" class="<?= $seccion === 'entrenadores' ? 'activo' : '' ?>">
                <i class="fa-solid fa-whistle"></i> <span>Entrenadores</span>
            </a>
            <a href="<?= URL_BASE ?>/clubes" class="<?= $seccion === 'clubes' ? 'activo' : '' ?>">
                <i class="fa-solid fa-building-flag"></i> <span>Clubes</span>
            </a>
            <a href="<?= URL_BASE ?>/categorias" class="<?= $seccion === 'categorias' ? 'activo' : '' ?>">
                <i class="fa-solid fa-weight-scale"></i> <span>Categorías</span>
            </a>
            <?php if (($_SESSION['usuario_rol'] ?? '') === 'Administrador'): ?>
            <a href="<?= URL_BASE ?>/usuarios" class="<?= $seccion === 'usuarios' ? 'activo' : '' ?>">
                <i class="fa-solid fa-users-gear"></i> <span>Usuarios</span>
            </a>
            <?php endif; ?>
        </nav>

        <div class="sidebar-footer">
            <small>v1.0 — MVC + POO</small>
        </div>
    </aside>

    <!-- =================== CONTENIDO =================== -->
    <div class="contenido-principal">

        <!-- Top bar -->
        <header class="topbar">
            <button class="btn-toggle d-md-none" onclick="document.querySelector('.sidebar').classList.toggle('abierto')">
                <i class="fa-solid fa-bars"></i>
            </button>
            <h1 class="titulo-pagina"><?= htmlspecialchars($titulo ?? 'Panel') ?></h1>
            <div class="usuario-info">
                <i class="fa-solid fa-circle-user"></i>
                <span><?= htmlspecialchars($_SESSION['usuario_username'] ?? 'Invitado') ?></span>
                <span class="badge-rol"><?= htmlspecialchars($_SESSION['usuario_rol'] ?? '') ?></span>
                <a href="<?= URL_BASE ?>/auth/logout" class="btn-logout" title="Cerrar sesión">
                    <i class="fa-solid fa-right-from-bracket"></i>
                </a>
            </div>
        </header>

        <main class="contenido">
