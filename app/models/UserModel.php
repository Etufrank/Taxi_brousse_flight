<?php

namespace app\models;

use Flight;
use PDO;

class UserModel
{
    public static function findById(int $id): ?array
    {
        $stmt = Flight::db()->runQuery(
            'SELECT id, role_id, nom, prenom, email, actif, created_at FROM utilisateur WHERE id = ? AND deleted_at IS NULL',
            [$id]
        );
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        return $user ?: null;
    }

    public static function findByEmail(string $email): ?array
    {
        $normalizedEmail = strtolower(trim($email));
        $stmt = Flight::db()->runQuery(
            'SELECT id, role_id, nom, prenom, email, mot_de_passe_hash, actif, created_at FROM utilisateur WHERE LOWER(email) = ? AND deleted_at IS NULL',
            [$normalizedEmail]
        );
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        return $user ?: null;
    }

    public static function getAll(): array
    {
        $stmt = Flight::db()->runQuery(
            'SELECT id, role_id, nom, prenom, email, actif, created_at FROM utilisateur WHERE deleted_at IS NULL ORDER BY id DESC'
        );

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function create(array $data): int
    {
        $hash = password_hash((string) $data['mot_de_passe'], PASSWORD_DEFAULT);

        Flight::db()->runQuery(
            'INSERT INTO utilisateur (role_id, nom, prenom, email, mot_de_passe_hash, actif) VALUES (?, ?, ?, ?, ?, ?)',
            [
                (int) ($data['role_id'] ?? 2),
                trim((string) $data['nom']),
                trim((string) $data['prenom']),
                strtolower(trim((string) $data['email'])),
                $hash,
                !empty($data['actif']) ? 1 : 0,
            ]
        );

        return (int) Flight::db()->lastInsertId();
    }

    public static function update(int $id, array $data): bool
    {
        $roleId = (int) ($data['role_id'] ?? 2);
        $nom = trim((string) $data['nom']);
        $prenom = trim((string) $data['prenom']);
        $email = strtolower(trim((string) $data['email']));
        $actif = !empty($data['actif']) ? 1 : 0;

        if (!empty($data['mot_de_passe'])) {
            $hash = password_hash((string) $data['mot_de_passe'], PASSWORD_DEFAULT);
            Flight::db()->runQuery(
                'UPDATE utilisateur SET role_id = ?, nom = ?, prenom = ?, email = ?, mot_de_passe_hash = ?, actif = ? WHERE id = ? AND deleted_at IS NULL',
                [$roleId, $nom, $prenom, $email, $hash, $actif, $id]
            );
        } else {
            Flight::db()->runQuery(
                'UPDATE utilisateur SET role_id = ?, nom = ?, prenom = ?, email = ?, actif = ? WHERE id = ? AND deleted_at IS NULL',
                [$roleId, $nom, $prenom, $email, $actif, $id]
            );
        }

        return true;
    }

    public static function softDelete(int $id): bool
    {
        Flight::db()->runQuery(
            'UPDATE utilisateur SET deleted_at = datetime(\'now\') WHERE id = ? AND deleted_at IS NULL',
            [$id]
        );

        return true;
    }

    public static function delete(int $id): bool
    {
        Flight::db()->runQuery(
            'DELETE FROM utilisateur WHERE id = ?',
            [$id]
        );

        return true;
    }

    public static function updatePassword(int $id, string $newPassword): bool
    {
        $hash = password_hash($newPassword, PASSWORD_DEFAULT);
        Flight::db()->runQuery(
            'UPDATE utilisateur SET mot_de_passe_hash = ? WHERE id = ? AND deleted_at IS NULL',
            [$hash, $id]
        );

        return true;
    }
}