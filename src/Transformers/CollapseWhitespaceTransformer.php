<?php

declare(strict_types=1);

namespace SSolWEB\StringMorpher\Transformers;

use SSolWEB\StringMorpher\Contracts\StringTransformerInterface;

/**
 * Transformer for collapsing consecutive whitespace characters into a single space.
 *
 * @package SSolWEB\StringMorpher\Transformers
 */
final class CollapseWhitespaceTransformer implements StringTransformerInterface
{
    /**
     * Collapse runs of whitespace into a single space and trim leading/trailing whitespace.
     *
     * @param string $input The string to transform.
     * @param mixed ...$args Not used.
     * @return string The string with collapsed whitespace.
     */
    public function transform(string $input, mixed ...$args): string
    {
        $collapsed = preg_replace('/\s+/u', ' ', $input);

        if ($collapsed === null) {
            $collapsed = preg_replace('/\s+/', ' ', $input) ?? $input;
        }

        return trim($collapsed, ' ');
    }
}
