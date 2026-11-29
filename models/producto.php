<?php

class Producto
{
    private $pdo;

    public function __construct($pdo)
    {
        $this->pdo = $pdo;
    }

    // Regla de Visibilidad: Producto activo, Marca activa, Categoría activa y Padre activo
    private function getBaseVisibilitySQL()
    {
        return " FROM productos p
                INNER JOIN marcas m ON p.marca_id = m.id
                INNER JOIN categorias c ON p.categoria_id = c.id
                LEFT JOIN categorias cp ON c.categoria_padre_id = cp.id
                WHERE p.activo = 1
                  AND m.activo = 1
                  AND c.activo = 1
                  AND (cp.id IS NULL OR cp.activo = 1)";
    }

    // Subconsulta de ranking promedio calculado desde comentarios aprobados
    private function getRatingSelectSQL()
    {
        return "COALESCE(ROUND((
                    SELECT AVG(cm.ranking)
                    FROM comentarios cm
                    WHERE cm.producto_id = p.id
                      AND cm.aprobado = 1
                )), 0) AS ranking";
    }

    public function getHomeFeatured()
    {
        $ratingExpr = $this->getRatingSelectSQL();
        $sql = "SELECT p.*, m.nombre AS marca, {$ratingExpr} "
            . $this->getBaseVisibilitySQL() . "
                AND (
                    p.destacado = 1
                    OR (
                        SELECT COALESCE(AVG(cm.ranking), 0)
                        FROM comentarios cm
                        WHERE cm.producto_id = p.id
                          AND cm.aprobado = 1
                    ) >= 4
                )
                ORDER BY RAND() LIMIT 6";

        $stmt = $this->pdo->query($sql);
        return $stmt->fetchAll();
    }

    public function getCatalog($cat_id = null, $marca_ids = [], $orden = 'destacados')
    {
        $ratingExpr = $this->getRatingSelectSQL();
        $sql = "SELECT p.*, m.nombre AS marca, {$ratingExpr} " . $this->getBaseVisibilitySQL();
        $params = [];

        if ($cat_id) {
            $sql .= " AND (p.categoria_id = ? OR c.categoria_padre_id = ?)";
            $params[] = $cat_id;
            $params[] = $cat_id;
        }

        if (!empty($marca_ids)) {
            $in = str_repeat('?,', count($marca_ids) - 1) . '?';
            $sql .= " AND p.marca_id IN ($in)";
            $params = array_merge($params, $marca_ids);
        }

        // 4 Criterios de orden (Destacados primero siempre)
        switch ($orden) {
            case 'rating_desc':
                $sql .= " ORDER BY p.destacado DESC, ranking DESC, p.id DESC";
                break;
            case 'az':
                $sql .= " ORDER BY p.destacado DESC, p.nombre ASC";
                break;
            case 'za':
                $sql .= " ORDER BY p.destacado DESC, p.nombre DESC";
                break;
            default: // destacados
                $sql .= " ORDER BY p.destacado DESC, p.id DESC";
                break;
        }

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function getDetailPublic($id)
    {
        $ratingExpr = $this->getRatingSelectSQL();
        $sql = "SELECT p.*, m.nombre AS marca, c.nombre AS categoria, {$ratingExpr} "
            . $this->getBaseVisibilitySQL() . "
                AND p.id = ?";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function getAllAdmin($cat_id = null)
    {
        $ratingExpr = $this->getRatingSelectSQL();
        $sql = "SELECT p.*, m.nombre AS marca, c.nombre AS categoria, {$ratingExpr}
                FROM productos p
                INNER JOIN marcas m ON p.marca_id = m.id
                INNER JOIN categorias c ON p.categoria_id = c.id";
        $params = [];

        if ($cat_id) {
            $sql .= " WHERE p.categoria_id = ?";
            $params[] = $cat_id;
        }

        $sql .= " ORDER BY p.id DESC";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function getByIdAdmin($id)
    {
        $ratingExpr = $this->getRatingSelectSQL();
        $stmt = $this->pdo->prepare("SELECT p.*, {$ratingExpr} FROM productos p WHERE p.id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function guardar($datos, $id = null)
    {
        if ($id) {
            $sql = "UPDATE productos SET nombre=?, descripcion=?, modelo=?, precio=?, categoria_id=?, marca_id=?, imagen=?, destacado=? WHERE id=?";
            $params = [
                $datos['nombre'],
                $datos['descripcion'],
                $datos['modelo'],
                $datos['precio'],
                $datos['categoria_id'],
                $datos['marca_id'],
                $datos['imagen'],
                $datos['destacado'],
                $id
            ];
        } else {
            $sql = "INSERT INTO productos (nombre, descripcion, modelo, precio, categoria_id, marca_id, imagen, destacado, activo) VALUES (?, ?, ?, ?, ?, ?, ?, ?, 1)";
            $params = [
                $datos['nombre'],
                $datos['descripcion'],
                $datos['modelo'],
                $datos['precio'],
                $datos['categoria_id'],
                $datos['marca_id'],
                $datos['imagen'],
                $datos['destacado']
            ];
        }

        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute($params);
    }

    public function toggleEstado($id)
    {
        $stmt = $this->pdo->prepare("UPDATE productos SET activo = NOT activo WHERE id = ?");
        return $stmt->execute([$id]);
    }
}
