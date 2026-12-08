<?php

namespace Tests\Unit;

use App\Support\QrImage;
use Tests\TestCase;

class QrImageTest extends TestCase
{
    public function test_url_menu_memakai_app_url(): void
    {
        config(['app.url' => 'http://192.168.1.10:8000/']);

        $this->assertSame('http://192.168.1.10:8000/menu/abc123', QrImage::menuUrl('abc123'));
    }

    public function test_svg_valid(): void
    {
        $svg = QrImage::svg('http://contoh.test/menu/abc123');

        $this->assertStringContainsString('<svg', $svg);
    }

    public function test_svg_inline_tanpa_baris_xml(): void
    {
        $this->assertStringNotContainsString('<?xml', QrImage::svgInline('http://contoh.test/menu/abc123'));
    }
}
