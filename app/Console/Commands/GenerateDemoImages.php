<?php

namespace App\Console\Commands;

use Database\Seeders\DemoCatalog;
use Illuminate\Console\Command;
use Illuminate\Support\Str;

/** Generates simple, original SVG placeholder art (gradient + emoji) for the demo catalog. */
class GenerateDemoImages extends Command
{
    protected $signature = 'demo:images';

    protected $description = 'Generate SVG placeholder images for demo restaurants and menu items into public/images';

    public function handle(): int
    {
        $menuDir = public_path('images/menu');
        $restDir = public_path('images/restaurants');
        @mkdir($menuDir, 0755, true);
        @mkdir($restDir, 0755, true);

        $count = 0;
        foreach (DemoCatalog::restaurants() as $r) {
            file_put_contents("$restDir/{$r['slug']}.svg", $this->svg($r['colors'], $r['emoji'], 1200, 600, true));
            $count++;

            foreach ($r['menu'] as $i => [$category, $name, , , $emoji]) {
                // Shift each dish's gradient a little so a menu doesn't look uniform.
                $colors = [$this->shade($r['colors'][0], ($i % 4) * 12), $this->shade($r['colors'][1], -($i % 3) * 14)];
                file_put_contents("$menuDir/{$r['slug']}-".Str::slug($name).'.svg', $this->svg($colors, $emoji, 480, 480, false));
                $count++;
            }
        }

        $this->info("Generated {$count} images in public/images.");

        return self::SUCCESS;
    }

    private function svg(array $colors, string $emoji, int $w, int $h, bool $cover): string
    {
        [$a, $b] = $colors;
        $cx = $w / 2;
        $cy = $h / 2;
        $size = (int) ($h * ($cover ? 0.5 : 0.42));
        $plate = (int) ($h * ($cover ? 0.36 : 0.36));

        $extra = '';
        if ($cover) {
            // Scattered, faded emojis for a playful cover pattern
            foreach ([[0.12, 0.25, 0.14], [0.2, 0.78, 0.1], [0.82, 0.22, 0.12], [0.9, 0.72, 0.16], [0.35, 0.12, 0.09], [0.66, 0.86, 0.09]] as [$x, $y, $s]) {
                $extra .= sprintf('<text x="%d" y="%d" font-size="%d" text-anchor="middle" opacity="0.28">%s</text>', $w * $x, $h * $y, $h * $s * 1.6, $emoji);
            }
        }

        return <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 {$w} {$h}" width="{$w}" height="{$h}" role="img">
  <defs>
    <linearGradient id="g" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="{$a}"/><stop offset="1" stop-color="{$b}"/></linearGradient>
    <radialGradient id="p" cx="50%" cy="40%" r="60%"><stop offset="0" stop-color="#fff" stop-opacity=".55"/><stop offset="1" stop-color="#fff" stop-opacity=".18"/></radialGradient>
  </defs>
  <rect width="{$w}" height="{$h}" fill="url(#g)"/>
  <circle cx="{$cx}" cy="{$cy}" r="{$plate}" fill="url(#p)"/>
  <circle cx="{$cx}" cy="{$cy}" r="{$plate}" fill="none" stroke="#fff" stroke-opacity=".5" stroke-width="3"/>
  {$extra}
  <text x="{$cx}" y="{$cy}" font-size="{$size}" text-anchor="middle" dominant-baseline="central" font-family="'Noto Color Emoji','Apple Color Emoji','Segoe UI Emoji',sans-serif">{$emoji}</text>
</svg>
SVG;
    }

    private function shade(string $hex, int $amount): string
    {
        $hex = ltrim($hex, '#');
        $rgb = array_map(fn ($c) => max(0, min(255, hexdec($c) + $amount)), str_split($hex, 2));

        return sprintf('#%02x%02x%02x', ...$rgb);
    }
}
