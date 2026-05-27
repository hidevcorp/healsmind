<?php

declare(strict_types=1);

namespace App\Core;

final class Security
{
    public static function encrypt(string $plaintext, string $key): string
    {
        $iv = random_bytes(12);
        $tag = '';
        $cipher = openssl_encrypt($plaintext, 'aes-256-gcm', $key, OPENSSL_RAW_DATA, $iv, $tag);
        return base64_encode($iv . $tag . $cipher);
    }
}
