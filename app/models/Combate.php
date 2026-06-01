<?php
declare(strict_types=1);

/**
 * Modelo Combate
 * Operaciones sobre la tabla `combates`.
 */
class Combate extends Model
{
    protected string $tabla = 'combates';
    protected string $claveP = 'id_combate';

    /**
     * Lista los combates resolviendo nombres de atletas y torneo.
     *
     * @return array<int,object>
     */
    public function obtenerTodosConRelaciones(): array
    {
        $sql = "SELECT cb.*,
                       CONCAT_WS(' ', al.pnombre_atleta, al.apellido_atleta) AS atleta_local,
                       CONCAT_WS(' ', av.pnombre_atleta, av.apellido_atleta) AS atleta_visitante,
                       t.nombre AS nombre_torneo
                FROM combates cb
                INNER JOIN atleta al ON cb.id_atleta_local     = al.id_atleta
                INNER JOIN atleta av ON cb.id_atleta_visitante = av.id_atleta
                LEFT  JOIN torneo t  ON cb.id_torneo           = t.id_torneo
                ORDER BY cb.fecha DESC, cb.id_combate DESC";
        return $this->db->query($sql)->fetchAll();
    }

    /**
     * Cuenta combates ocurridos en el mes actual.
     */
    public function contarMesActual(): int
    {
        $sql = "SELECT COUNT(*) FROM combates
                WHERE MONTH(fecha) = MONTH(CURRENT_DATE())
                  AND YEAR(fecha)  = YEAR(CURRENT_DATE())";
        return (int) $this->db->query($sql)->fetchColumn();
    }
}
