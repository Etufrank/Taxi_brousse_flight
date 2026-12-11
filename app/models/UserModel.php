<?php

namespace app\models;

use Flight;
use PDO;

class UserModel
{
    public static function findById(int $id): ?array
    {
        $stmt = Flight::db()->runQuery(
            'SELECT id, role_id, nom, prenom, email, pending_email, email_verified_at, actif, created_at FROM utilisateur WHERE id = ? AND deleted_at IS NULL',
            [$id]
        );
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        return $user ?: null;
    }

    public static function findByEmail(string $email): ?array
    {
        $normalizedEmail = strtolower(trim($email));
        $stmt = Flight::db()->runQuery(
            'SELECT id, role_id, nom, prenom, email, pending_email, email_verified_at, mot_de_passe_hash, actif, created_at FROM utilisateur WHERE LOWER(email) = ? AND deleted_at IS NULL',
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

    public static function emailIsInUse(string $email, ?int $exceptUserId = null): bool
    {
        $sql = 'SELECT COUNT(*) FROM utilisateur
                WHERE (LOWER(email) = ? OR LOWER(pending_email) = ?)
                  AND deleted_at IS NULL';
        $params = [strtolower(trim($email)), strtolower(trim($email))];
        if ($exceptUserId !== null) {
            $sql .= ' AND id != ?';
            $params[] = $exceptUserId;
        }

        return (int) Flight::db()->fetchField($sql, $params) > 0;
    }

    public static function findPendingEmail(int $id): ?string
    {
        $stmt = Flight::db()->runQuery(
            'SELECT pending_email FROM utilisateur WHERE id = ? AND deleted_at IS NULL',
            [$id]
        );
        $email = $stmt->fetchColumn();
        return is_string($email) && $email !== '' ? $email : null;
    }

    public static function paginate(array $filters = []): array
    {
        $q = trim((string) ($filters['q'] ?? ''));
        $role = (int) ($filters['role_id'] ?? 0);
        $sort = (string) ($filters['sort'] ?? 'id');
        $dir = strtoupper((string) ($filters['dir'] ?? 'DESC')) === 'ASC' ? 'ASC' : 'DESC';
        $page = max(1, (int) ($filters['page'] ?? 1));
        $perPage = max(1, min(50, (int) ($filters['per_page'] ?? 8)));

        $allowedSorts = [
            'id' => 'id',
            'nom' => 'nom',
            'email' => 'email',
            'role_id' => 'role_id',
        ];
        $orderColumn = $allowedSorts[$sort] ?? 'id';

        $where = ['deleted_at IS NULL'];
        $params = [];

        if ($q !== '') {
            $where[] = '(LOWER(nom) LIKE ? OR LOWER(prenom) LIKE ? OR LOWER(email) LIKE ?)';
            $like = '%' . strtolower($q) . '%';
            $params[] = $like;
            $params[] = $like;
            $params[] = $like;
        }

        if ($role > 0) {
            $where[] = 'role_id = ?';
            $params[] = $role;
        }

        $whereSql = implode(' AND ', $where);
        $total = (int) Flight::db()->fetchField(
            "SELECT COUNT(*) FROM utilisateur WHERE $whereSql",
            $params
        );
        $totalPages = max(1, (int) ceil($total / $perPage));
        $page = min($page, $totalPages);
        $offset = ($page - 1) * $perPage;

        $stmt = Flight::db()->runQuery(
            "SELECT id, role_id, nom, prenom, email, pending_email, email_verified_at, actif, created_at
            FROM utilisateur
            WHERE $whereSql
            ORDER BY $orderColumn $dir
            LIMIT ? OFFSET ?",
            array_merge($params, [$perPage, $offset])
        );

        return [
            'items' => $stmt->fetchAll(PDO::FETCH_ASSOC),
            'total' => $total,
            'page' => $page,
            'per_page' => $perPage,
            'total_pages' => $totalPages,
        ];
    }

    public static function create(array $data): int
    {
        $hash = password_hash((string) $data['mot_de_passe'], PASSWORD_DEFAULT);

        Flight::db()->runQuery(
            'INSERT INTO utilisateur (role_id, nom, prenom, email, mot_de_passe_hash, actif, email_verified_at) VALUES (?, ?, ?, ?, ?, ?, ?)',
            [
                (int) ($data['role_id'] ?? 2),
                trim((string) $data['nom']),
                trim((string) $data['prenom']),
                strtolower(trim((string) $data['email'])),
                $hash,
                !empty($data['actif']) ? 1 : 0,
                $data['email_verified_at'] ?? null,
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

        $current = self::findById($id);
        if (!$current) {
            return false;
        }

        $emailChanged = strtolower((string) $current['email']) !== $email;
        $pendingEmail = $emailChanged ? $email : ($current['pending_email'] ?? null);

        if (!empty($data['mot_de_passe'])) {
            $hash = password_hash((string) $data['mot_de_passe'], PASSWORD_DEFAULT);
            Flight::db()->runQuery(
                'UPDATE utilisateur SET role_id = ?, nom = ?, prenom = ?, pending_email = ?,
                 email_verified_at = CASE WHEN ? = 1 THEN NULL ELSE email_verified_at END,
                 mot_de_passe_hash = ?, actif = ? WHERE id = ? AND deleted_at IS NULL',
                [$roleId, $nom, $prenom, $pendingEmail, $emailChanged ? 1 : 0, $hash, $actif, $id]
            );
        } else {
            Flight::db()->runQuery(
                'UPDATE utilisateur SET role_id = ?, nom = ?, prenom = ?, pending_email = ?,
                 email_verified_at = CASE WHEN ? = 1 THEN NULL ELSE email_verified_at END,
                 actif = ? WHERE id = ? AND deleted_at IS NULL',
                [$roleId, $nom, $prenom, $pendingEmail, $emailChanged ? 1 : 0, $actif, $id]
            );
        }

        return true;
    }

    public static function softDelete(int $id): bool
    {
        $stmt = Flight::db()->runQuery(
            'UPDATE utilisateur SET deleted_at = datetime(\'now\') WHERE id = ? AND deleted_at IS NULL',
            [$id]
        );

        return $stmt->rowCount() > 0;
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