<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Iniciar Sesión | Boxeo Omar Catari</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Inter:wght@400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="<?= URL_BASE ?>/css/estilo.css">
</head>
<body>
<div class="login-wrapper">
    <div class="login-card">
        <div class="login-logo">
            <i class="fa-solid fa-hand-fist"></i>
            <h2>OMAR CATARI</h2>
            <p>Gimnasio de Boxeo</p>
        </div>

        <?php if (!empty($error)): ?>
            <div class="alert alert-danger py-2 small">
                <i class="fa-solid fa-triangle-exclamation"></i> <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <form method="post" action="<?= URL_BASE ?>/auth/login">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf) ?>">
            <div class="mb-3">
                <label class="form-label">Usuario</label>
                <input name="username" type="text" class="form-control" required autofocus>
            </div>
            <div class="mb-4">
                <label class="form-label">Contraseña</label>
                <input name="password" type="password" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-deportivo w-100">
                <i class="fa-solid fa-right-to-bracket"></i> Ingresar
            </button>
        </form>

        <div class="text-center mt-3">
            <small class="text-muted">Sistema de gestión de atletas y combates</small>
        </div>
    </div>
</div>
</body>
</html>
