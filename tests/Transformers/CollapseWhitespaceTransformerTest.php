<?php

declare(strict_types=1);

namespace SSolWEB\StringMorpher\Tests\Transformers;

use PHPUnit\Framework\TestCase;
use SSolWEB\StringMorpher\Instances\StringMorpherInstance;
use SSolWEB\StringMorpher\StringMorpher as SM;
use SSolWEB\StringMorpher\Transformers\CollapseWhitespaceTransformer;

class CollapseWhitespaceTransformerTest extends TestCase
{
    public static function paramProvider(): array
    {
        return [
            ['a b c', "  a \n  b\tc  "],
            ['a b c d e f g', "a   b\tc\nd\r\ne\rf\vg\f"],
            ['hello', '   hello   '],
            ['a b c', 'a b c'],
            ['', ''],
            ['', '   '],
            ['', "\t\n\r\v\f"],
            ['', "\u{00A0}  "],
            ['hello world', "\u{00A0}hello\u{00A0}\u{00A0}world\u{00A0}"],
            ['日本語 テスト', "\u{3000}日本語\u{3000}\u{3000}テスト\u{3000}"],
            ['Olá mundo café', "  Olá\t\tmundo\n café  "],
            ["\0", "  \0  "],
            ["\xFF a b", "  \xFF\t  a \n b  "],
        ];
    }

    public function testTransform()
    {
        $transformer = new CollapseWhitespaceTransformer();

        foreach ($this->paramProvider() as $args) {
            $expected = array_shift($args);
            $result = $transformer->transform(...$args);
            $this->assertEquals($expected, $result);
        }
    }

    public function testFacade()
    {
        foreach ($this->paramProvider() as $args) {
            $expected = array_shift($args);
            $result = SM::collapseWhitespace(...$args);
            $this->assertEquals($expected, $result);
            $this->assertInstanceOf(StringMorpherInstance::class, $result);
        }
    }

    public function testFacadeAcceptsNull()
    {
        $result = SM::collapseWhitespace(null);
        $this->assertEquals('', $result);
        $this->assertInstanceOf(StringMorpherInstance::class, $result);
    }

    public function testFluent()
    {
        $actual = SM::make("  Hello \n\t World  ")
            ->collapseWhitespace()
            ->toLower();

        $this->assertEquals('hello world', $actual);
        $this->assertInstanceOf(StringMorpherInstance::class, $actual);
    }

    public function testInvalidUtf8Fallback()
    {
        $transformer = new CollapseWhitespaceTransformer();
        $result = $transformer->transform("  \xC3\x28\t\n  hello   world  ");

        $this->assertSame("\xC3\x28 hello world", $result);
    }
}
