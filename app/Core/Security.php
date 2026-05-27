<?php

declare(strict_types=1);

namespace App\Core;

use RuntimeException;

final class Security
{
    private const CIPHER = 'aes-256-gcm';
    private const IV_LENGTH = 12;
    private const TAG_LENGTH = 16;

    public static function encrypt(string $plaintext, string $key): string
    {
        $normalizedKey = self::normalizeKey($key);
        $iv = random_bytes(self::IV_LENGTH);
        $tag = '';

        $cipher = openssl_encrypt($plaintext, self::CIPHER, $normalizedKey, OPENSSL_RAW_DATA, $iv, $tag);
        if ($cipher === false) {
            throw new RuntimeException('Unable to encrypt payload');
        }

        return base64_encode($iv . $tag . $cipher);
    }

    public static function decrypt(string $payload, string $key): string
    {
        $decoded = base64_decode($payload, true);
        if ($decoded === false || strlen($decoded) <= self::IV_LENGTH + self::TAG_LENGTH) {
            throw new RuntimeException('Invalid encrypted payload');
        }

        $iv = substr($decoded, 0, self::IV_LENGTH);
        $tag = substr($decoded, self::IV_LENGTH, self::TAG_LENGTH);
        $cipherText = substr($decoded, self::IV_LENGTH + self::TAG_LENGTH);

        $plainText = openssl_decrypt($cipherText, self::CIPHER, self::normalizeKey($key), OPENSSL_RAW_DATA, $iv, $tag);
        if ($plainText === false) {
            throw new RuntimeException('Unable to decrypt payload');
        }

        return $plainText;
    }

    private static function normalizeKey(string $key): string
    {
        if ($key === '') {
            throw new RuntimeException('Encryption key must not be empty');
        }

        return hash('sha256', $key, true);
    }
}
