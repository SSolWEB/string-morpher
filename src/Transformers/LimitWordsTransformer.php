<?php

declare(strict_types=1);

namespace SSolWEB\StringMorpher\Transformers;

use SSolWEB\StringMorpher\Contracts\StringTransformerInterface;

/**
 * Transformer for limiting word count.
 *
 * @package SSolWEB\StringMorpher\Transformers
 */
final class LimitWordsTransformer implements StringTransformerInterface
{
    /**
     * Limit the word count.
     *
     * @param string $input The string to transform.
     * @param mixed ...$args Arguments: [0] => int $words, [1] => string|null $end (optional).
     * @return string The limited string.
     */
    public function transform(string $input, mixed ...$args): string
    {
        $words = (int) ($args[0] ?? 100);
        $end = (string) ($args[1] ?? '...');
        if ($words < 1) {
            return $end;
        }

        $count = preg_match_all('/\S+/u', $input, $matches, PREG_OFFSET_CAPTURE);
        if ($count === false) {
            $count = preg_match_all('/\S+/', $input, $matches, PREG_OFFSET_CAPTURE);
        }
        if ($count === false || $count <= $words) {
            return $input;
        }

        [$lastWord, $offset] = $matches[0][$words - 1];
        return rtrim(substr($input, 0, $offset + strlen($lastWord))) . $end;
    }
}
