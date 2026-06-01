<?php
declare(strict_types=1);

/**
 * Modelo Usuario
 * Operaciones sobre la tabla `usuarios` (login y administración).
 */
class Usuario extends Model
{
    protected string $tabla = 'usuarios';
    protected string $claveP = 'id';

    /**
     * Busca un usuario por su nombre de usuario.
     */
    public function buscarPorUsername(string $username): ?object
    {
        $stmt = $this->db->prepare("SELECT * FROM usuarios WHERE username = :u LIMIT 1");
        $stmt->execute([':u' => $username]);
        $u = $stmt->fetch();
        return $u === false ? null : $u;
    }
}
