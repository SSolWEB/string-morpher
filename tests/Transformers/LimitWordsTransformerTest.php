<?php

declare(strict_types=1);

namespace SSolWEB\StringMorpher\Tests\Transformers;

use PHPUnit\Framework\TestCase;
use SSolWEB\StringMorpher\Transformers\LimitWordsTransformer;
use SSolWEB\StringMorpher\StringMorpher as SM;
use SSolWEB\StringMorpher\Instances\StringMorpherInstance;

class LimitWordsTransformerTest extends TestCase
{
    public function testTransform()
    {
        $transformer = new LimitWordsTransformer();

        $input = 'The quick brown fox';
        $tests = [
            ['The quick brown...', $input, 3],
            ['The quick brown[...]', $input, 3, '[...]'],
            ['The quick brown', $input, 3, ''],
            ['The quick brown...', $input, '3', null],
            ['fox', 'fox', 1],
            [$input, $input, 4],
            [$input, $input],
            [rtrim(str_repeat('a ', 100)) . '...', str_repeat('a ', 101)],
            ['', '', 1],
            [" \t ", " \t ", 1],
            ['...', $input, 0],
            ['...', $input, -1],
            ['', $input, 0, ''],
            ['The  quick   brown...', 'The  quick   brown fox', 3],
            ['  The quick...', '  The quick brown fox', 2],
            ["The\nquick...", "The\nquick brown fox", 2],
            ['hello, world...', 'hello, world again', 2],
            ['Olá mundo café...', 'Olá mundo café extra', 3],
            ["a\xff b...", "a\xff b c", 2],
        ];

        foreach ($tests as $test) {
            $expected = array_shift($test);
            $this->assertSame($expected, $transformer->transform(...$test));
        }
    }

    public function testFacade()
    {
        $result = SM::limitWords('The quick brown fox', 3);
        $this->assertInstanceOf(StringMorpherInstance::class, $result);
        $this->assertSame('The quick brown...', (string) $result);
        $this->assertSame('', (string) SM::limitWords(null, 3));
        $this->assertSame('the quick brown...', (string) SM::make('The quick brown fox')->limitWords(3)->toLower());
    }
}
