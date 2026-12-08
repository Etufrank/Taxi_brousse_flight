<?php

namespace app\models;

use Flight;
use PDO;

class UserModel
{
    public static function findById(int $id): ?array
    {
        $stmt = Flight::db()->runQuery(
            'SELECT id, role_id, nom, prenom, email, actif, created_at FROM utilisateur WHERE id = ?',
            [$id]
        );
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        return $user ?: null;
    }

    public static function findByEmail(string $email): ?array
    {
        $stmt = Flight::db()->runQuery(
            'SELECT id, role_id, nom, prenom, email, mot_de_passe_hash, actif, created_at FROM utilisateur WHERE email = ?',
            [$email]
        );
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        return $user ?: null;
    }

    public static function getAll(): array
    {
        $stmt = Flight::db()->runQuery(
            'SELECT id, role_id, nom, prenom, email, actif, created_at FROM utilisateur ORDER BY id DESC'
        );

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function create(array $data): int
    {
        $hash = password_hash($data['mot_de_passe'], PASSWORD_DEFAULT);

        Flight::db()->runQuery(
            'INSERT INTO utilisateur (role_id, nom, prenom, email, mot_de_passe_hash, actif) VALUES (?, ?, ?, ?, ?, ?)',
            [
                $data['role_id'] ?? 2,
                $data['nom'],
                $data['prenom'],
                $data['email'],
                $hash,
                $data['actif'] ?? 1,
            ]
        );

        return (int) Flight::db()->lastInsertId();
    }

    public static function update(int $id, array $data): bool
    {
        if (!empty($data['mot_de_passe'])) {
            $hash = password_hash($data['mot_de_passe'], PASSWORD_DEFAULT);
            Flight::db()->runQuery(
                'UPDATE utilisateur SET role_id = ?, nom = ?, prenom = ?, email = ?, mot_de_passe_hash = ?, actif = ? WHERE id = ?',
                [
                    $data['role_id'],
                    $data['nom'],
                    $data['prenom'],
                    $data['email'],
                    $hash,
                    $data['actif'] ?? 1,
                    $id,
                ]
            );
        } else {
            Flight::db()->runQuery(
                'UPDATE utilisateur SET role_id = ?, nom = ?, prenom = ?, email = ?, actif = ? WHERE id = ?',
                [
                    $data['role_id'],
                    $data['nom'],
                    $data['prenom'],
                    $data['email'],
                    $data['actif'] ?? 1,
                    $id,
                ]
            );
        }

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
    public static function updatePassword(int $id, string$newPassword): bool
    {
        $hash = password_hash($newPassword, PASSWORD_DEFAULT);
        Flight::db()->runQuery(
            'UPDATE utilisateur SET mot_de_passe_hash = ? WHERE id = ?',
            [$hash,$id]
        );

        return true;
    }
}