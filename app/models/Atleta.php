<?php
declare(strict_types=1);

/**
 * Modelo Atleta
 * Maneja las operaciones de la tabla `atleta`.
 * Respeta el esquema original (incluido el campo sapellido_entrenador).
 */
class Atleta extends Model
{
    protected string $tabla = 'atleta';
    protected string $claveP = 'id_atleta';

    /**
     * Obtiene los atletas con datos del club y la categoría (JOIN).
     *
     * @return array<int,object>
     */
    public function obtenerTodosConRelaciones(): array
    {
        $sql = "SELECT a.*, c.nombre_club, cat.categoria AS nombre_categoria
                FROM atleta a
                LEFT JOIN clubes c   ON a.id_club = c.id_club
                LEFT JOIN categorias cat ON a.id_categoria = cat.id
                ORDER BY a.apellido_atleta, a.pnombre_atleta";
        return $this->db->query($sql)->fetchAll();
    }

    /**
     * Cuenta atletas según un estado dado.
     */
    public function contarPorEstado(string $estado): int
    {
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM atleta WHERE estado = :estado");
        $stmt->execute([':estado' => $estado]);
        return (int) $stmt->fetchColumn();
    }
}
