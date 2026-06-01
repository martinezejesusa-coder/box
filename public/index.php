<?php
declare(strict_types=1);

/**
 * Punto de entrada único del sistema (Front Controller).
 * Todas las peticiones pasan por aquí gracias al .htaccess.
 */

session_start();

// URL base del proyecto. Cambiar si se instala en una subcarpeta distinta.
define('URL_BASE', 'http://localhost/gimnasio_omar_catari/public');

// Carga del núcleo
require_once '../app/core/Model.php';
require_once '../app/core/Controller.php';
require_once '../app/core/App.php';

// Inicia el router
new App();
