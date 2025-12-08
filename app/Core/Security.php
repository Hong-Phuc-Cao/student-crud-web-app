<?php
declare(strict_types=1);

namespace StudentCRUDApp\Src\Core;

class Security
{
    public static function e(string $value): string
    {
        return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }

    public static function sanitizeString(?string $value): string
    {
        $value = $value ?? '';
        $value = trim($value);
        return $value;
    }

    public static function sanitizeArray(array $data): array
    {
        $out = [];
        foreach ($data as $key => $value) {
            if (is_array($value)) {
                $out[$key] = self::sanitizeArray($value);
            } else {
                $out[$key] = self::sanitizeString((string)$value);
            }
        }
        return $out;
    }
}
