<?php

declare(strict_types=1);

namespace CodeMarkt\NumberToWords\Tests\Unit;

use CodeMarkt\NumberToWords\Support\Formatter;
use CodeMarkt\NumberToWords\Tests\TestCase;

class FormatterTest extends TestCase
{
    public function test_formats_lowercase(): void
    {
        $this->assertEquals('hello world', Formatter::format('HELLO WORLD', 'lowercase'));
    }

    public function test_formats_uppercase(): void
    {
        $this->assertEquals('HELLO WORLD', Formatter::format('hello world', 'uppercase'));
    }

    public function test_formats_ucfirst(): void
    {
        $result = Formatter::format('hello world', 'ucfirst');
        $this->assertStringContainsString('Hello', $result);
    }

    public function test_replaces_separator(): void
    {
        $this->assertEquals('hello-world', Formatter::format('hello world', 'lowercase', '-'));
        $this->assertEquals('hello_world', Formatter::format('hello world', 'lowercase', '_'));
    }

    public function test_handles_turkish_characters(): void
    {
        $this->assertEquals('türk lirası', Formatter::format('TÜRK LİRASI', 'lowercase', ' ', 'tr'));
        $this->assertEquals('TÜRK LİRASI', Formatter::format('türk lirası', 'uppercase', ' ', 'tr'));
    }
}
