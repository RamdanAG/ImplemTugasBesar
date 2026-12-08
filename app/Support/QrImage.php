<?php

namespace App\Support;

use BaconQrCode\Renderer\Image\SvgImageBackEnd;
use BaconQrCode\Renderer\ImageRenderer;
use BaconQrCode\Renderer\RendererStyle\RendererStyle;
use BaconQrCode\Writer;

class QrImage
{
    public static function menuUrl(string $token): string
    {
        return rtrim(config('app.url'), '/') . '/menu/' . $token;
    }

    public static function svg(string $isi, int $ukuran = 280): string
    {
        $renderer = new ImageRenderer(new RendererStyle($ukuran, 2), new SvgImageBackEnd());

        return (new Writer($renderer))->writeString($isi);
    }

    public static function svgInline(string $isi, int $ukuran = 280): string
    {
        return preg_replace('/^<\?xml[^>]*\?>\s*/', '', self::svg($isi, $ukuran));
    }
}
