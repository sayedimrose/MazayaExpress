<?php

namespace App\Support;

class SearchIndexer
{
    public static function normalize(string $text): string
    {
        $text = mb_strtolower(trim((string) $text));
        $text = preg_replace('/[\x{064B}-\x{065F}\x{0670}\x{0640}]/u', '', $text);
        $text = preg_replace('/[^\p{L}\p{N}]+/u', ' ', $text);
        return trim(preg_replace('/\s+/u', ' ', $text));
    }

    public static function encodeToken(string $word): string
    {
        if (preg_match('/[\x{0600}-\x{06FF}]/u', $word)) return $word;

        $w = mb_strtolower($word);
        $w = str_replace('ph', 'f', $w);
        $w = strtr($w, [
            'v' => 'w', 'c' => 'k', 'q' => 'k', 's' => 'z',
            'i' => 'y', 'o' => 'u', 'a' => 'e',
        ]);
        $w = preg_replace('/[aeiouy]/', '', $w);
        return $w === '' ? mb_strtolower($word) : $w;
    }

    public static function encodeQuery(array $tokens): string
    {
        $parts = [];
        foreach ($tokens as $token) {
            if (mb_strlen($token) < 3) continue;
            $parts[] = '+' . self::encodeToken($token) . '*';
        }
        return trim(implode(' ', $parts));
    }

    public static function buildSearchKey(string $description, string $description2 = ''): string
    {
        $text = self::normalize($description . ' ' . $description2);
        $words = array_values(array_filter(explode(' ', $text)));
        $encoded = [];
        foreach ($words as $word) {
            $encoded[] = self::encodeToken($word);
        }
        return implode(' ', $encoded);
    }
}
