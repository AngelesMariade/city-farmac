<?php
class Marca
{
    private $pdo;

    public function __construct($pdo)
    {
        $this->pdo = $pdo;
    }

    public function getAllPublic()
    {
        $stmt = $this->pdo->query("SELECT * FROM marcas WHERE activo = 1 ORDER BY nombre ASC");
        return $stmt->fetchAll();
    }

    public function getAllAdmin()
    {
        $stmt = $this->pdo->query("SELECT * FROM marcas ORDER BY nombre ASC");
        return $stmt->fetchAll();
    }

    public function getById($id)
    {
        $stmt = $this->pdo->prepare("SELECT * FROM marcas WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function existeNombre($nombre, $excluir_id = null)
    {
        $sql = "SELECT COUNT(*) FROM marcas WHERE nombre = ?";
        $params = [$nombre];
        if ($excluir_id) {
            $sql .= " AND id != ?";
            $params[] = $excluir_id;
        }
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchColumn() > 0;
    }

    public function crear($nombre)
    {
        $stmt = $this->pdo->prepare("INSERT INTO marcas (nombre, activo) VALUES (?, 1)");
        return $stmt->execute([$nombre]);
    }

    public function actualizar($id, $nombre)
    {
        $stmt = $this->pdo->prepare("UPDATE marcas SET nombre = ? WHERE id = ?");
        return $stmt->execute([$nombre, $id]);
    }

    public function toggleEstado($id)
    {
        $stmt = $this->pdo->prepare("UPDATE marcas SET activo = NOT activo WHERE id = ?");
        return $stmt->execute([$id]);
    }
}
