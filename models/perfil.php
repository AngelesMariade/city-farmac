<?php

class Perfil
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function obtenerTodos(): array
    {
        $sql = 'SELECT id, nombre, descripcion FROM perfiles ORDER BY id ASC';
        $stmt = $this->pdo->query($sql);
        return $stmt->fetchAll();
    }

    public function obtenerSecciones(): array
    {
        $sql = 'SELECT id, clave, nombre FROM secciones ORDER BY id ASC';
        $stmt = $this->pdo->query($sql);
        return $stmt->fetchAll();
    }

    public function obtenerClavesSeccionesPorPerfil(?int $perfilId): array
    {
        if ($perfilId === null || $perfilId <= 0) {
            return [];
        }

        $sql = 'SELECT s.clave
                FROM perfil_seccion ps
                INNER JOIN secciones s ON s.id = ps.seccion_id
                WHERE ps.perfil_id = :perfil_id
                ORDER BY s.id ASC';

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':perfil_id' => $perfilId]);

        return $stmt->fetchAll(PDO::FETCH_COLUMN);
    }

    public function obtenerIdsSeccionesPorPerfil(int $perfilId): array
    {
        $sql = 'SELECT seccion_id FROM perfil_seccion WHERE perfil_id = :perfil_id';
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':perfil_id' => $perfilId]);

        return array_map('intval', $stmt->fetchAll(PDO::FETCH_COLUMN));
    }

    public function sincronizarSecciones(int $perfilId, array $seccionIds): bool
    {
        $this->pdo->beginTransaction();

        try {
            $stmtDelete = $this->pdo->prepare('DELETE FROM perfil_seccion WHERE perfil_id = :perfil_id');
            $stmtDelete->execute([':perfil_id' => $perfilId]);

            if (!empty($seccionIds)) {
                $stmtInsert = $this->pdo->prepare(
                    'INSERT INTO perfil_seccion (perfil_id, seccion_id) VALUES (:perfil_id, :seccion_id)'
                );

                foreach ($seccionIds as $seccionId) {
                    $seccionId = (int) $seccionId;
                    if ($seccionId > 0) {
                        $stmtInsert->execute([
                            ':perfil_id'  => $perfilId,
                            ':seccion_id' => $seccionId,
                        ]);
                    }
                }
            }

            $this->pdo->commit();
            return true;
        } catch (\Throwable $e) {
            $this->pdo->rollBack();
            throw $e;
        }
    }
}
