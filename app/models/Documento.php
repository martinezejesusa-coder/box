<?php
declare(strict_types=1);

/**
 * Modelo Documento
 * Operaciones sobre la tabla `documentos`.
 */
class Documento extends Model
{
    protected string $tabla = 'documentos';
    protected string $claveP = 'id_documentos';

    /**
     * Documentos asociados a un atleta.
     *
     * @return array<int,object>
     */
    public function obtenerPorAtleta(int $idAtleta): array
    {
        $stmt = $this->db->prepare(
            "SELECT * FROM documentos WHERE id_atleta = :id ORDER BY fecha_subida DESC"
        );
        $stmt->execute([':id' => $idAtleta]);
        return $stmt->fetchAll();
    }
}
