<?php
class Categoria
{
    private $pdo;

    public function __construct($pdo)
    {
        $this->pdo = $pdo;
    }

    // Obtener menú de públicas con regla de visibilidad
    public function getTreePublic()
    {
        $sql = "SELECT c.* FROM categorias c 
                WHERE c.activo = 1 AND c.categoria_padre_id IS NULL";
        $stmt = $this->pdo->query($sql);
        $padres = $stmt->fetchAll();

        foreach ($padres as &$padre) {
            $sqlSub = "SELECT * FROM categorias WHERE activo = 1 AND categoria_padre_id = ?";
            $stmtSub = $this->pdo->prepare($sqlSub);
            $stmtSub->execute([$padre['id']]);
            $padre['subs'] = $stmtSub->fetchAll();
        }
        return $padres;
    }

    public function getAllAdmin($padre_id = null)
    {
        if ($padre_id === null) {
            $stmt = $this->pdo->prepare("SELECT c.*, (SELECT COUNT(*) FROM categorias sub WHERE sub.categoria_padre_id = c.id) as total_subs FROM categorias c WHERE c.categoria_padre_id IS NULL");
            $stmt->execute();
        } else {
            $stmt = $this->pdo->prepare("SELECT * FROM categorias WHERE categoria_padre_id = ?");
            $stmt->execute([$padre_id]);
        }
        return $stmt->fetchAll();
    }

    public function getById($id)
    {
        $stmt = $this->pdo->prepare("SELECT * FROM categorias WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function existeNombre($nombre, $padre_id = null, $excluir_id = null)
    {
        $sql = "SELECT COUNT(*) FROM categorias WHERE nombre = ? AND ";
        $sql .= ($padre_id === null) ? "categoria_padre_id IS NULL" : "categoria_padre_id = ?";
        $params = ($padre_id === null) ? [$nombre] : [$nombre, $padre_id];

        if ($excluir_id) {
            $sql .= " AND id != ?";
            $params[] = $excluir_id;
        }

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchColumn() > 0;
    }

    public function crear($nombre, $categoria_padre_id)
    {
        $stmt = $this->pdo->prepare("INSERT INTO categorias (nombre, categoria_padre_id, activo) VALUES (?, ?, 1)");
        return $stmt->execute([$nombre, $categoria_padre_id ?: null]);
    }

    public function actualizar($id, $nombre, $categoria_padre_id)
    {
        $stmt = $this->pdo->prepare("UPDATE categorias SET nombre = ?, categoria_padre_id = ? WHERE id = ?");
        return $stmt->execute([$nombre, $categoria_padre_id ?: null, $id]);
    }

    public function toggleEstado($id)
    {
        $stmt = $this->pdo->prepare("UPDATE categorias SET activo = NOT activo WHERE id = ?");
        return $stmt->execute([$id]);
    }
}
