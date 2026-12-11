<?php

declare(strict_types=1);

namespace app\models;

use Flight;
use InvalidArgumentException;
use PDO;

class AuditLogModel
{
    public static function record(
        ?int $actorUserId,
        string $action,
        ?string $targetType = null,
        ?int $targetId = null,
        array $details = []
    ): void {
        $encodedDetails = $details === [] ? null : json_encode($details, JSON_UNESCAPED_UNICODE);
        if ($details !== [] && $encodedDetails === false) {
            throw new InvalidArgumentException('Les détails du journal ne peuvent pas être encodés.');
        }

        Flight::db()->runQuery(
            'INSERT INTO audit_log (actor_user_id, action, target_type, target_id, details)
             VALUES (?, ?, ?, ?, ?)',
            [$actorUserId, $action, $targetType, $targetId, $encodedDetails]
        );
    }

    public static function paginate(array $filters = []): array
    {
        $action = trim((string) ($filters['action'] ?? ''));
        $userId = max(0, (int) ($filters['user_id'] ?? 0));
        $dateFrom = trim((string) ($filters['date_from'] ?? ''));
        $dateTo = trim((string) ($filters['date_to'] ?? ''));
        $page = max(1, (int) ($filters['page'] ?? 1));
        $perPage = max(1, min(50, (int) ($filters['per_page'] ?? 20)));

        $where = ['1 = 1'];
        $params = [];
        if ($action !== '') {
            $where[] = 'a.action = ?';
            $params[] = $action;
        }
        if ($userId > 0) {
            $where[] = 'a.actor_user_id = ?';
            $params[] = $userId;
        }
        if (self::isValidDate($dateFrom)) {
            $where[] = "date(a.created_at) >= date(?)";
            $params[] = $dateFrom;
        }
        if (self::isValidDate($dateTo)) {
            $where[] = "date(a.created_at) <= date(?)";
            $params[] = $dateTo;
        }

        $whereSql = implode(' AND ', $where);
        $total = (int) Flight::db()->fetchField(
            "SELECT COUNT(*) FROM audit_log a WHERE $whereSql",
            $params
        );
        $totalPages = max(1, (int) ceil($total / $perPage));
        $page = min($page, $totalPages);
        $offset = ($page - 1) * $perPage;
        $stmt = Flight::db()->runQuery(
            "SELECT a.id, a.actor_user_id, a.action, a.target_type, a.target_id,
                    a.details, a.created_at, u.nom, u.prenom, u.email
             FROM audit_log a
             LEFT JOIN utilisateur u ON u.id = a.actor_user_id
             WHERE $whereSql
             ORDER BY a.created_at DESC, a.id DESC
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

    public static function actions(): array
    {
        $stmt = Flight::db()->runQuery('SELECT DISTINCT action FROM audit_log ORDER BY action');
        return $stmt->fetchAll(PDO::FETCH_COLUMN);
    }

    private static function isValidDate(string $value): bool
    {
        $date = \DateTimeImmutable::createFromFormat('!Y-m-d', $value);
        return $date !== false && $date->format('Y-m-d') === $value;
    }
}
