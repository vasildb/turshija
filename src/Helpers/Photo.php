<?php

namespace Vasil\Turshija\Helpers;

class Photo
{
    private const DATE_PREFIX = '/^(\d{4}-\d{2}-\d{2})[-_ ]+/';

    // Names cameras and phones give photos, which say nothing about what's in them.
    private const CAMERA_NAME = '/^(img|dsc|dscn|dscf|pxl|pano|mvimg|dji|gopr|p)[-_]?\d[\w-]*$|^\d+([-_]\d+)*$/i';

    /**
     * Alt text from a descriptive file name: "2026-11-03-lamppost-at-sunset.jpg" -> "Lamppost at sunset".
     * Camera names like "IMG_5488.jpeg" give an empty string.
     */
    public static function alt(string $name): string
    {
        $base = pathinfo($name, PATHINFO_FILENAME);
        $base = preg_replace(self::DATE_PREFIX, '', $base);

        if ($base === '' || preg_match(self::CAMERA_NAME, $base)) {
            return '';
        }

        $text = trim(preg_replace('/\s+/', ' ', str_replace(['-', '_'], ' ', $base)));

        return mb_strtoupper(mb_substr($text, 0, 1)) . mb_substr($text, 1);
    }

    public static function date(string $name): ?string
    {
        return preg_match(self::DATE_PREFIX, $name, $m) ? $m[1] : null;
    }

    /**
     * Newest first: date-prefixed photos by their date, then the rest by name, descending.
     */
    public static function sort(array $names): array
    {
        usort($names, function (string $a, string $b): int {
            $dateA = self::date($a);
            $dateB = self::date($b);

            if ($dateA !== null && $dateB !== null) {
                return strcmp($dateB, $dateA) ?: strnatcasecmp($b, $a);
            }

            if ($dateA !== null || $dateB !== null) {
                return $dateA !== null ? -1 : 1;
            }

            return strnatcasecmp($b, $a);
        });

        return $names;
    }
}
