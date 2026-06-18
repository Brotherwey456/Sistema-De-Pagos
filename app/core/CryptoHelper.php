<?php

class CryptoHelper
{
    private static $cipher = 'aes-256-cbc';

    private static function getKey()
    {
        $config = require dirname(__DIR__, 2) . '/config/config.php';
        return hash('sha256', $config['encryption_key'], true);
    }

    public static function encrypt($plaintext)
    {
        if ($plaintext === null || $plaintext === '') return '';
        $ivlen = openssl_cipher_iv_length(self::$cipher);
        $iv = openssl_random_pseudo_bytes($ivlen);
        $ciphertext = openssl_encrypt($plaintext, self::$cipher, self::getKey(), OPENSSL_RAW_DATA, $iv);
        return base64_encode($iv . $ciphertext);
    }

    public static function decrypt($data)
    {
        if (empty($data)) return '';
        // Only attempt decryption if it looks like encrypted base64 data
        if (!self::isEncrypted($data)) return $data;
        $data = base64_decode($data);
        if ($data === false) return '';
        $ivlen = openssl_cipher_iv_length(self::$cipher);
        $iv = substr($data, 0, $ivlen);
        $ciphertext = substr($data, $ivlen);
        $decrypted = openssl_decrypt($ciphertext, self::$cipher, self::getKey(), OPENSSL_RAW_DATA, $iv);
        return $decrypted !== false ? $decrypted : '';
    }

    public static function isEncrypted($data)
    {
        if (empty($data)) return false;
        // Must be a valid base64 string (AES output is always base64 with certain length)
        $decoded = base64_decode($data, true);
        if ($decoded === false) return false;
        $ivlen = openssl_cipher_iv_length(self::$cipher);
        return strlen($decoded) > $ivlen;
    }
}
