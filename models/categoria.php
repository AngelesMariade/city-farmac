<?php

class Categoria
{
    private $pdo;

    public function __construct($pdo)
    {
        $this->pdo = $pdo;
    }

    public function getAllAdmin()
    {
        $sql = "SELECT c.*, cp.nombre AS padre_nombre
                FROM categorias c
                LEFT JOIN categorias cp ON c.categoria_padre_id = cp.id
                ORDER BY COALESCE(c.categoria_padre_id, c.id) ASC, c.categoria_padre_id IS NOT NULL ASC, c.id ASC";
        $stmt = $this->pdo->query($sql);
        return $stmt->fetchAll();
    }

    public function getById($id)
    {
        $stmt = $this->pdo->prepare("SELECT * FROM categorias WHERE id = ?");
        $stmt->execute([(int)$id]);
        return $stmt->fetch();
    }

    public function getTreePublic()
    {
        $sql = "SELECT c.*
                FROM categorias c
                WHERE c.activo = 1 AND c.categoria_padre_id IS NULL
                ORDER BY c.nombre ASC, c.id ASC";
        $stmt = $this->pdo->query($sql);
        $padres = $stmt->fetchAll();

        $sqlSub = "SELECT *
                   FROM categorias
                   WHERE activo = 1 AND categoria_padre_id = ?
                   ORDER BY nombre ASC, id ASC";
        $stmtSub = $this->pdo->prepare($sqlSub);

        foreach ($padres as &$padre) {
            $stmtSub->execute([(int)$padre['id']]);
            $padre['subs'] = $stmtSub->fetchAll();
        }
        unset($padre);

        return $padres;
    }

    public function existeNombre($nombre, $padre_id = null, $excluir_id = null)
    {
        $sql = "SELECT COUNT(*) FROM categorias WHERE LOWER(nombre) = LOWER(?)";
        $params = [$nombre];

        if ($padre_id !== null) {
            $sql .= " AND categoria_padre_id = ?";
            $params[] = (int)$padre_id;
        } else {
            $sql .= " AND categoria_padre_id IS NULL";
        }

        if ($excluir_id) {
            $sql .= " AND id != ?";
            $params[] = (int)$excluir_id;
        }

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return (int)$stmt->fetchColumn() > 0;
    }

    public function crear($nombre, $padre_id = null)
    {
        $sql = "INSERT INTO categorias (nombre, categoria_padre_id, activo) VALUES (?, ?, 1)";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([$nombre, $padre_id !== null ? (int)$padre_id : null]);
    }

    public function actualizar($id, $nombre, $padre_id = null)
    {
        $sql = "UPDATE categorias SET nombre = ?, categoria_padre_id = ? WHERE id = ?";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([$nombre, $padre_id !== null ? (int)$padre_id : null, (int)$id]);
    }

    public function toggleEstado($id)
    {
        $sql = "UPDATE categorias SET activo = NOT activo WHERE id = ?";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([(int)$id]);
    }
}
