<?php

declare(strict_types=1);

namespace CodeMarkt\NumberToWords\Tests\Unit;

use CodeMarkt\NumberToWords\Support\Parser;
use CodeMarkt\NumberToWords\Tests\TestCase;

class ParserTest extends TestCase
{
    public function test_parses_integer(): void
    {
        $this->assertEquals(123.0, Parser::parse(123));
    }

    public function test_parses_float(): void
    {
        $this->assertEquals(123.45, Parser::parse(123.45));
    }

    public function test_parses_turkish_format(): void
    {
        $this->assertEquals(8097.21, Parser::parse('8.097,21'));
        $this->assertEquals(18500.90, Parser::parse('18 500,90'));
    }

    public function test_parses_english_format(): void
    {
        $this->assertEquals(1200.56, Parser::parse('1,200.56'));
        $this->assertEquals(5000.0, Parser::parse('5,000'));
    }

    public function test_parses_simple_decimal(): void
    {
        $this->assertEquals(123.45, Parser::parse('123,45'));
        $this->assertEquals(123.45, Parser::parse('123.45'));
    }

    public function test_parses_with_spaces(): void
    {
        $this->assertEquals(1000.0, Parser::parse('1 000'));
        $this->assertEquals(1000.50, Parser::parse('1 000,50'));
    }
}
