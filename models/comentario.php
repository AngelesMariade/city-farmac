<?php

class Comentario
{
    private $pdo;

    public function __construct($pdo)
    {
        $this->pdo = $pdo;
    }

    public function getApprovedByProduct($producto_id)
    {
        $stmt = $this->pdo->prepare(
            "SELECT * FROM comentarios WHERE producto_id = ? AND aprobado = 1 ORDER BY fecha_creacion DESC"
        );
        $stmt->execute([(int)$producto_id]);
        return $stmt->fetchAll();
    }

    public function getAverageRanking($producto_id)
    {
        $stmt = $this->pdo->prepare(
            "SELECT AVG(ranking) AS promedio FROM comentarios WHERE producto_id = ? AND aprobado = 1"
        );
        $stmt->execute([(int)$producto_id]);
        $res = $stmt->fetch();
        return ($res && $res['promedio'] !== null) ? round((float)$res['promedio'], 1) : 0;
    }

    public function getAllAdmin($estado_filtro = null)
    {
        $sql = "SELECT c.*, p.nombre AS producto_nombre
                FROM comentarios c
                INNER JOIN productos p ON c.producto_id = p.id";
        $params = [];

        if ($estado_filtro === '1' || $estado_filtro === 1 || $estado_filtro === 'aprobados') {
            $sql .= " WHERE c.aprobado = 1";
        } elseif ($estado_filtro === '0' || $estado_filtro === 0 || $estado_filtro === 'pendientes' || $estado_filtro === 'inactivos') {
            $sql .= " WHERE c.aprobado = 0";
        }

        $sql .= " ORDER BY c.fecha_creacion DESC";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function toggleAprobado($id)
    {
        $stmt = $this->pdo->prepare("UPDATE comentarios SET aprobado = NOT aprobado WHERE id = ?");
        return $stmt->execute([(int)$id]);
    }

    public function yaComentoHoyPorIp(string $ip): bool
    {
        $stmt = $this->pdo->prepare(
            "SELECT COUNT(*) FROM comentarios WHERE ip = :ip AND DATE(fecha_creacion) = CURDATE()"
        );
        $stmt->execute([':ip' => $ip]);
        return (int) $stmt->fetchColumn() > 0;
    }

    public function crearPendiente(array $data): bool
    {
        $stmt = $this->pdo->prepare(
            "INSERT INTO comentarios (producto_id, email, comentario, ranking, ip, aprobado, fecha_creacion)
             VALUES (:producto_id, :email, :comentario, :ranking, :ip, :aprobado, NOW())"
        );
        return $stmt->execute([
            ':producto_id' => (int) $data['producto_id'],
            ':email'       => (string) $data['email'],
            ':comentario'  => (string) $data['comentario'],
            ':ranking'     => (int) $data['ranking'],
            ':ip'          => (string) $data['ip'],
            ':aprobado'    => isset($data['aprobado']) ? (int) $data['aprobado'] : 0,
        ]);
    }
}