<?php
declare(strict_types=1);

/**
 * Modelo Torneo
 * Operaciones sobre la tabla `torneo`.
 */
class Torneo extends Model
{
    protected string $tabla = 'torneo';
    protected string $claveP = 'id_torneo';

    /**
     * Cuenta los torneos con estado "proximo".
     */
    public function contarProximos(): int
    {
        $stmt = $this->db->query("SELECT COUNT(*) FROM torneo WHERE estado = 'proximo'");
        return (int) $stmt->fetchColumn();
    }
}
