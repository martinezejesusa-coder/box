<?php
declare(strict_types=1);

/**
 * Modelo Club
 * Operaciones sobre la tabla `clubes`.
 */
class Club extends Model
{
    protected string $tabla = 'clubes';
    protected string $claveP = 'id_club';

    /**
     * Devuelve los clubes con el nombre del entrenador asignado.
     *
     * @return array<int,object>
     */
    public function obtenerTodosConEntrenador(): array
    {
        $sql = "SELECT c.*,
                       CONCAT_WS(' ', e.nombre_entrenador, e.apellido_entrenador) AS entrenador
                FROM clubes c
                LEFT JOIN entrenador e ON c.id_entrenador = e.id_entrenador
                ORDER BY c.nombre_club";
        return $this->db->query($sql)->fetchAll();
    }
}
