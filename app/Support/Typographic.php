<?php

namespace App\Support;

class Typographic
{
    /**
     * Keep the last N words together to reduce orphaned last lines.
     */
    public static function preventOrphans(string $value, int $keep = 2): string
    {
        $value = trim($value);

        if ($value === '' || str_contains($value, '<') || str_contains($value, "\n")) {
            return $value;
        }

        // Skip very short labels / single words.
        $words = preg_split('/\s+/u', $value, -1, PREG_SPLIT_NO_EMPTY) ?: [];

        if (count($words) <= 1) {
            return $value;
        }

        if (count($words) <= $keep) {
            return implode("\u{00A0}", $words);
        }

        $tail = array_splice($words, -$keep);

        return implode(' ', $words).' '.implode("\u{00A0}", $tail);
    }
}
