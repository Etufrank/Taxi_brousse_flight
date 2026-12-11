<?php

declare(strict_types=1);

namespace app\helpers;

use RuntimeException;

class MailOutbox
{
    public static function url(string $path): string
    {
        $baseUrl = rtrim((string) (getenv('APP_BASE_URL') ?: 'http://localhost:8000'), '/');
        if (!filter_var($baseUrl, FILTER_VALIDATE_URL) || !in_array(parse_url($baseUrl, PHP_URL_SCHEME), ['http', 'https'], true)) {
            throw new RuntimeException('APP_BASE_URL doit être une URL HTTP ou HTTPS valide.');
        }

        return $baseUrl . '/' . ltrim($path, '/');
    }

    public static function deliver(string $email, string $subject, string $url): void
    {
        $directory = __DIR__ . '/../log';
        if (!is_dir($directory) && !mkdir($directory, 0700, true) && !is_dir($directory)) {
            throw new RuntimeException('Impossible de créer le répertoire de la boîte mail de test.');
        }
        if (!chmod($directory, 0700)) {
            throw new RuntimeException('Impossible de protéger le répertoire de la boîte mail de test.');
        }

        $path = $directory . '/mail-outbox.log';
        $entry = json_encode([
            'created_at' => gmdate(DATE_ATOM),
            'to' => $email,
            'subject' => $subject,
            'url' => $url,
        ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);

        if ($entry === false) {
            throw new RuntimeException('Impossible de préparer le message de test.');
        }

        $handle = fopen($path, 'ab');
        if ($handle === false) {
            throw new RuntimeException('Impossible d’écrire dans la boîte mail de test.');
        }

        try {
            if (!flock($handle, LOCK_EX)) {
                throw new RuntimeException('Impossible de verrouiller la boîte mail de test.');
            }
            if (!chmod($path, 0600)) {
                throw new RuntimeException('Impossible de protéger les permissions de la boîte mail de test.');
            }

            $line = $entry . PHP_EOL;
            if (fwrite($handle, $line) !== strlen($line) || !fflush($handle)) {
                throw new RuntimeException('Impossible d’écrire dans la boîte mail de test.');
            }
        } finally {
            flock($handle, LOCK_UN);
            fclose($handle);
        }
    }
}
