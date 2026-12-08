<?php

class Usuario
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function buscarPorEmail(string $email): ?array
    {
        $sql = 'SELECT u.id, u.nombre, u.email, u.password, u.perfil_id, u.activo, p.nombre AS perfil_nombre
                FROM usuarios u
                LEFT JOIN perfiles p ON p.id = u.perfil_id
                WHERE u.email = :email
                LIMIT 1';

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':email' => mb_strtolower(trim($email))]);
        $row = $stmt->fetch();

        return $row ?: null;
    }

    public function buscarPorId(int $id): ?array
    {
        $sql = 'SELECT u.id, u.nombre, u.email, u.perfil_id, u.activo, p.nombre AS perfil_nombre
                FROM usuarios u
                LEFT JOIN perfiles p ON p.id = u.perfil_id
                WHERE u.id = :id
                LIMIT 1';

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();

        return $row ?: null;
    }

    public function existeEmail(string $email): bool
    {
        $sql = 'SELECT COUNT(*) FROM usuarios WHERE email = :email';
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':email' => mb_strtolower(trim($email))]);

        return (int) $stmt->fetchColumn() > 0;
    }

    public function crear(string $nombre, string $email, string $passwordPlano, ?int $perfilId = null, int $activo = 1): int
    {
        $hash = password_hash($passwordPlano, PASSWORD_DEFAULT);

        $sql = 'INSERT INTO usuarios (nombre, email, password, perfil_id, activo)
                VALUES (:nombre, :email, :password, :perfil_id, :activo)';

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            ':nombre'    => trim($nombre),
            ':email'     => mb_strtolower(trim($email)),
            ':password'  => $hash,
            ':perfil_id' => $perfilId,
            ':activo'    => $activo ? 1 : 0,
        ]);

        return (int) $this->pdo->lastInsertId();
    }

    public function obtenerTodos(): array
    {
        $sql = 'SELECT u.id, u.nombre, u.email, u.perfil_id, u.activo, p.nombre AS perfil_nombre
                FROM usuarios u
                LEFT JOIN perfiles p ON p.id = u.perfil_id
                ORDER BY u.id ASC';

        $stmt = $this->pdo->query($sql);
        return $stmt->fetchAll();
    }

    public function actualizarAcceso(int $id, ?int $perfilId, int $activo): bool
    {
        $sql = 'UPDATE usuarios
                SET perfil_id = :perfil_id, activo = :activo
                WHERE id = :id';

        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([
            ':perfil_id' => $perfilId,
            ':activo'    => $activo ? 1 : 0,
            ':id'        => $id,
        ]);
    }
}
