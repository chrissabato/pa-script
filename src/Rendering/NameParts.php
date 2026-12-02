<?php

declare(strict_types=1);

namespace App\Rendering;

/**
 * Splits a player's one-string name into first and last name for layouts
 * that print them on separate lines (the spot sheet). The last name is the
 * last word, plus any particles before it ("de la Cruz", "Van Dyke") and
 * suffixes after it ("Smith Jr.", "Jones III"); everything before is the
 * first name ("Mary Kate").
 */
final class NameParts
{
    private const PARTICLES = [
        'da', 'das', 'de', 'del', 'della', 'der', 'di', 'do', 'dos', 'du',
        'la', 'le', 'st', 'st.', 'ten', 'ter', 'van', 'von',
    ];

    private const SUFFIXES = ['jr', 'jr.', 'sr', 'sr.', 'ii', 'iii', 'iv', 'v'];

    /**
     * @return array{0: string, 1: string} [first, last]; a one-word name is
     *     all last name
     */
    public static function split(string $name): array
    {
        $words = preg_split('/\s+/', trim($name), -1, PREG_SPLIT_NO_EMPTY) ?: [];
        if (count($words) < 2) {
            return ['', implode(' ', $words)];
        }

        // Suffixes, then the surname itself, then particles — always leaving
        // at least one word for the first name.
        $last = count($words) - 1;
        while ($last > 1 && in_array(strtolower(rtrim($words[$last], ',')), self::SUFFIXES, true)) {
            $last--;
        }
        $start = $last;
        while ($start > 1 && in_array(strtolower($words[$start - 1]), self::PARTICLES, true)) {
            $start--;
        }

        return [
            implode(' ', array_slice($words, 0, $start)),
            implode(' ', array_slice($words, $start)),
        ];
    }
}
