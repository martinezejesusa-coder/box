<?php
declare(strict_types=1);

/**
 * Clase Database
 * --------------------------------------------------------------
 * Maneja la conexión única (patrón Singleton) a la base de datos
 * MySQL mediante PDO con sentencias preparadas.
 *
 * Editar los valores de host, usuario, contraseña y nombre de la
 * base de datos según el entorno donde se instale el sistema.
 * --------------------------------------------------------------
 */
class Database
{
    /** @var string Servidor MySQL */
    private string $host = 'localhost';

    /** @var string Usuario de la base de datos */
    private string $usuario = 'root';

    /** @var string Contraseña del usuario */
    private string $contrasena = '';

    /** @var string Nombre de la base de datos */
    private string $baseDatos = 'gimnasio_boxeo_omar_catari';

    /** @var string Juego de caracteres */
    private string $charset = 'utf8mb4';

    /** @var PDO|null Instancia única de la conexión */
    private static ?PDO $conexion = null;

    /**
     * Devuelve la instancia única de PDO.
     * Si aún no existe, la crea con los parámetros configurados.
     *
     * @return PDO Conexión PDO lista para usar.
     */
    public function conectar(): PDO
    {
        if (self::$conexion === null) {
            $dsn = "mysql:host={$this->host};dbname={$this->baseDatos};charset={$this->charset}";

            $opciones = [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_OBJ,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ];

            try {
                self::$conexion = new PDO($dsn, $this->usuario, $this->contrasena, $opciones);
            } catch (PDOException $e) {
                // En producción, registrar el error en log y mostrar mensaje genérico
                die('Error de conexión a la base de datos: ' . $e->getMessage());
            }
        }

        return self::$conexion;
    }
}
