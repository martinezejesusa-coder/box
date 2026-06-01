<?php
declare(strict_types=1);

require_once __DIR__ . '/../../config/Database.php';

/**
 * Clase Model
 * --------------------------------------------------------------
 * Modelo base con utilidades genéricas de acceso a datos vía PDO.
 * Las clases concretas (Atleta, Combate, etc.) heredan de aquí y
 * definen su tabla y clave primaria.
 * --------------------------------------------------------------
 */
abstract class Model
{
    /** @var PDO Conexión PDO compartida */
    protected PDO $db;

    /** @var string Nombre de la tabla (definido por la clase hija) */
    protected string $tabla = '';

    /** @var string Nombre de la clave primaria (definido por la clase hija) */
    protected string $claveP = 'id';

    public function __construct()
    {
        $this->db = (new Database())->conectar();
    }

    /**
     * Obtiene todos los registros de la tabla.
     *
     * @return array<int,object>
     */
    public function obtenerTodos(): array
    {
        $sql = "SELECT * FROM {$this->tabla}";
        return $this->db->query($sql)->fetchAll();
    }

    /**
     * Obtiene un registro por su clave primaria.
     */
    public function obtenerPorId(int $id): ?object
    {
        $sql = "SELECT * FROM {$this->tabla} WHERE {$this->claveP} = :id LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $id]);
        $resultado = $stmt->fetch();
        return $resultado === false ? null : $resultado;
    }

    /**
     * Inserta un registro a partir de un arreglo asociativo columna=>valor.
     *
     * @param array<string,mixed> $datos
     * @return int ID insertado.
     */
    public function insertar(array $datos): int
    {
        $columnas = implode(', ', array_keys($datos));
        $marcadores = ':' . implode(', :', array_keys($datos));
        $sql = "INSERT INTO {$this->tabla} ({$columnas}) VALUES ({$marcadores})";
        $stmt = $this->db->prepare($sql);
        foreach ($datos as $col => $val) {
            $stmt->bindValue(':' . $col, $val);
        }
        $stmt->execute();
        return (int) $this->db->lastInsertId();
    }

    /**
     * Actualiza un registro por su clave primaria.
     *
     * @param array<string,mixed> $datos
     */
    public function actualizar(int $id, array $datos): bool
    {
        $sets = [];
        foreach (array_keys($datos) as $col) {
            $sets[] = "{$col} = :{$col}";
        }
        $sql = "UPDATE {$this->tabla} SET " . implode(', ', $sets)
             . " WHERE {$this->claveP} = :__id";
        $stmt = $this->db->prepare($sql);
        foreach ($datos as $col => $val) {
            $stmt->bindValue(':' . $col, $val);
        }
        $stmt->bindValue(':__id', $id, PDO::PARAM_INT);
        return $stmt->execute();
    }

    /**
     * Elimina un registro por su clave primaria.
     */
    public function eliminar(int $id): bool
    {
        $sql = "DELETE FROM {$this->tabla} WHERE {$this->claveP} = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([':id' => $id]);
    }
}
