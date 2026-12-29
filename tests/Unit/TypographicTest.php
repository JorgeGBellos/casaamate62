<?php

namespace Tests\Unit;

use App\Support\Typographic;
use PHPUnit\Framework\TestCase;

class TypographicTest extends TestCase
{
    public function test_it_keeps_the_last_words_together(): void
    {
        $this->assertSame("Hotel con una\u{00A0}experiencia", Typographic::preventOrphans('Hotel con una experiencia'));
    }

    public function test_it_leaves_html_untouched(): void
    {
        $html = '<span class="italic">Daypass</span>';

        $this->assertSame($html, Typographic::preventOrphans($html));
    }
}
