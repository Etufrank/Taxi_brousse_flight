<?php

declare(strict_types=1);

namespace app\models;

use Flight;
use PDO;
use Throwable;

class AuthSecurityModel
{
    public static function allowRequest(string $email, string $action, int $limit = 3): bool
    {
        if (!in_array($action, ['password_reset', 'email_verification'], true)) {
            throw new \InvalidArgumentException('Type de demande de sécurité non autorisé.');
        }

        $db = Flight::db();
        $db->beginTransaction();

        try {
            $emailHash = hash('sha256', strtolower(trim($email)));
            $stmt = $db->runQuery(
                'SELECT window_started_at, request_count
                 FROM auth_request_limit
                 WHERE email_hash = ? AND action = ?',
                [$emailHash, $action]
            );
            $row = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$row || strtotime((string) $row['window_started_at']) <= time() - 900) {
                $db->runQuery(
                    "INSERT INTO auth_request_limit (email_hash, action, window_started_at, request_count)
                     VALUES (?, ?, datetime('now'), 1)
                     ON CONFLICT(email_hash, action) DO UPDATE SET
                        window_started_at = datetime('now'),
                        request_count = 1",
                    [$emailHash, $action]
                );
                $db->commit();
                return true;
            }

            if ((int) $row['request_count'] >= $limit) {
                $db->commit();
                return false;
            }

            $db->runQuery(
                'UPDATE auth_request_limit
                 SET request_count = request_count + 1
                 WHERE email_hash = ? AND action = ?',
                [$emailHash, $action]
            );
            $db->commit();

            return true;
        } catch (Throwable $exception) {
            if ($db->inTransaction()) {
                $db->rollBack();
            }

            throw $exception;
        }
    }

    public static function createPasswordResetToken(int $userId): string
    {
        $token = bin2hex(random_bytes(32));
        $db = Flight::db();
        $db->beginTransaction();

        try {
            $db->runQuery(
                "UPDATE password_reset_token SET used_at = datetime('now')
                 WHERE utilisateur_id = ? AND used_at IS NULL",
                [$userId]
            );
            $db->runQuery(
                "INSERT INTO password_reset_token (utilisateur_id, token_hash, expires_at)
                 VALUES (?, ?, datetime('now', '+15 minutes'))",
                [$userId, hash('sha256', $token)]
            );
            $db->commit();

            return $token;
        } catch (Throwable $exception) {
            if ($db->inTransaction()) {
                $db->rollBack();
            }

            throw $exception;
        }
    }

    public static function createEmailVerificationToken(int $userId, string $email): string
    {
        $token = bin2hex(random_bytes(32));
        $db = Flight::db();
        $db->beginTransaction();

        try {
            $db->runQuery(
                "UPDATE email_verification_token SET used_at = datetime('now')
                 WHERE utilisateur_id = ? AND used_at IS NULL",
                [$userId]
            );
            $db->runQuery(
                "INSERT INTO email_verification_token
                    (utilisateur_id, email_to_verify, token_hash, expires_at)
                 VALUES (?, ?, ?, datetime('now', '+24 hours'))",
                [$userId, strtolower(trim($email)), hash('sha256', $token)]
            );
            $db->commit();

            return $token;
        } catch (Throwable $exception) {
            if ($db->inTransaction()) {
                $db->rollBack();
            }

            throw $exception;
        }
    }

    public static function isPasswordResetTokenValid(string $token): bool
    {
        return self::isTokenValid('password_reset_token', $token);
    }

    public static function consumePasswordResetToken(string $token, string $password): ?int
    {
        $db = Flight::db();
        $db->beginTransaction();

        try {
            $stmt = $db->runQuery(
                "SELECT utilisateur_id
                 FROM password_reset_token
                 WHERE token_hash = ? AND used_at IS NULL AND expires_at > datetime('now')",
                [hash('sha256', $token)]
            );
            $record = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$record) {
                $db->commit();
                return null;
            }

            $userId = (int) $record['utilisateur_id'];
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $updated = $db->runQuery(
                'UPDATE utilisateur
                 SET mot_de_passe_hash = ?
                 WHERE id = ? AND actif = 1 AND deleted_at IS NULL',
                [$hash, $userId]
            );

            if ($updated->rowCount() < 1) {
                $db->rollBack();
                return null;
            }

            $db->runQuery(
                "UPDATE password_reset_token
                 SET used_at = datetime('now')
                 WHERE utilisateur_id = ? AND used_at IS NULL",
                [$userId]
            );
            $db->commit();

            return $userId;
        } catch (Throwable $exception) {
            if ($db->inTransaction()) {
                $db->rollBack();
            }

            throw $exception;
        }
    }

    public static function isEmailVerificationTokenValid(string $token): bool
    {
        return self::isTokenValid('email_verification_token', $token);
    }

    public static function consumeEmailVerificationToken(string $token): ?int
    {
        $db = Flight::db();
        $db->beginTransaction();

        try {
            $stmt = $db->runQuery(
                "SELECT utilisateur_id, email_to_verify
                 FROM email_verification_token
                 WHERE token_hash = ? AND used_at IS NULL AND expires_at > datetime('now')",
                [hash('sha256', $token)]
            );
            $record = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$record) {
                $db->commit();
                return null;
            }

            $userId = (int) $record['utilisateur_id'];
            $updated = $db->runQuery(
                "UPDATE utilisateur
                 SET email = ?, pending_email = NULL, email_verified_at = datetime('now')
                 WHERE id = ? AND actif = 1 AND deleted_at IS NULL
                   AND (email = ? OR pending_email = ?)",
                [$record['email_to_verify'], $userId, $record['email_to_verify'], $record['email_to_verify']]
            );

            if ($updated->rowCount() < 1) {
                $db->rollBack();
                return null;
            }

            $db->runQuery(
                "UPDATE email_verification_token
                 SET used_at = datetime('now')
                 WHERE utilisateur_id = ? AND used_at IS NULL",
                [$userId]
            );
            $db->commit();

            return $userId;
        } catch (Throwable $exception) {
            if ($db->inTransaction()) {
                $db->rollBack();
            }

            throw $exception;
        }
    }

    private static function isTokenValid(string $table, string $token): bool
    {
        if (!in_array($table, ['password_reset_token', 'email_verification_token'], true) || $token === '') {
            return false;
        }

        return (int) Flight::db()->fetchField(
            "SELECT COUNT(*) FROM $table
             WHERE token_hash = ? AND used_at IS NULL AND expires_at > datetime('now')",
            [hash('sha256', $token)]
        ) > 0;
    }
}
