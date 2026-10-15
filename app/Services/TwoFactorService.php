<?php

namespace App\Services;

use chillerlan\QRCode\QRCode;
use chillerlan\QRCode\QROptions;

class TwoFactorService
{
    private const BASE32_CHARS = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ234567';

    /**
     * Generate a new 16-character Base32 secret key.
     */
    public static function generateSecretKey(int $length = 16): string
    {
        $secret = '';
        $randomBytes = random_bytes($length);
        for ($i = 0; $i < $length; $i++) {
            $secret .= self::BASE32_CHARS[ord($randomBytes[$i]) % 32];
        }

        return $secret;
    }

    /**
     * Decode a Base32 encoded string to binary.
     */
    public static function base32Decode(string $b32): string
    {
        $b32 = strtoupper(trim($b32));
        $buffer = 0;
        $bufferLength = 0;
        $output = '';

        for ($i = 0; $i < strlen($b32); $i++) {
            $char = $b32[$i];
            if ($char === '=' || $char === ' ' || $char === '-') {
                continue;
            }
            $val = strpos(self::BASE32_CHARS, $char);
            if ($val === false) {
                continue;
            }

            $buffer = ($buffer << 5) | $val;
            $bufferLength += 5;

            if ($bufferLength >= 8) {
                $bufferLength -= 8;
                $output .= chr(($buffer >> $bufferLength) & 0xFF);
            }
        }

        return $output;
    }

    /**
     * Calculate 6-digit TOTP code for a given timestamp.
     */
    public static function calculateCode(string $secret, ?int $timestamp = null): string
    {
        if ($timestamp === null) {
            $timestamp = time();
        }

        $timeSlice = (int) floor($timestamp / 30);
        $timePacked = pack('N*', 0) . pack('N*', $timeSlice);

        $binarySecret = self::base32Decode($secret);
        $hash = hash_hmac('sha1', $timePacked, $binarySecret, true);

        $offset = ord(substr($hash, -1)) & 0x0F;
        $truncatedHash = substr($hash, $offset, 4);
        $value = unpack('N', $truncatedHash)[1] & 0x7FFFFFFF;

        return str_pad((string) ($value % 1000000), 6, '0', STR_PAD_LEFT);
    }

    /**
     * Verify a 6-digit TOTP code with time discrepancy tolerance (+/- periods of 30 seconds).
     */
    public static function verifyCode(string $secret, string $code, int $discrepancy = 5): bool
    {
        $code = trim(preg_replace('/\D/', '', $code));
        if (strlen($code) !== 6) {
            return false;
        }

        $currentTime = time();
        for ($i = -$discrepancy; $i <= $discrepancy; $i++) {
            $calculated = self::calculateCode($secret, $currentTime + ($i * 30));
            if (hash_equals($calculated, $code)) {
                return true;
            }
        }

        return false;
    }

    /**
     * Generate 8 human-friendly one-time recovery codes (e.g., ABCD-1234).
     */
    public static function generateRecoveryCodes(int $count = 8): array
    {
        $codes = [];
        for ($i = 0; $i < $count; $i++) {
            $part1 = strtoupper(bin2hex(random_bytes(2)));
            $part2 = strtoupper(bin2hex(random_bytes(2)));
            $codes[] = $part1 . '-' . $part2;
        }

        return $codes;
    }

    /**
     * Get otpauth:// URL for authenticator apps.
     */
    public static function getOtpAuthUrl(string $issuer, string $accountName, string $secret): string
    {
        $label = rawurlencode($issuer) . ':' . rawurlencode($accountName);
        $encodedIssuer = rawurlencode($issuer);

        return "otpauth://totp/{$label}?secret={$secret}&issuer={$encodedIssuer}&algorithm=SHA1&digits=6&period=30";
    }

    /**
     * Generate an SVG QR code as base64 Data URI.
     */
    public static function generateQrCodeSvg(string $data): string
    {
        $options = new QROptions([
            'outputBase64' => true,
            'imageTransparent' => false,
            'scale' => 6,
        ]);

        return (new QRCode($options))->render($data);
    }
}
