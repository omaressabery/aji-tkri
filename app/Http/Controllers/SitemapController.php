<?php

namespace App\Http\Controllers;

use App\Models\Property;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Cache;

class SitemapController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(): Response
    {
        $xml = Cache::remember('sitemap.xml', now()->addHour(), function () {
            $urls = collect([
                ['loc' => route('home'), 'priority' => '1.0'],
                ['loc' => route('properties.index'), 'priority' => '0.9'],
            ]);

            Property::query()->published()->select('slug', 'updated_at')->chunk(500, function ($properties) use (&$urls) {
                foreach ($properties as $property) {
                    $urls->push([
                        'loc' => route('properties.show', $property),
                        'lastmod' => $property->updated_at->toAtomString(),
                        'priority' => '0.7',
                    ]);
                }
            });

            $items = $urls->map(function ($url) {
                $lastmod = isset($url['lastmod']) ? "<lastmod>{$url['lastmod']}</lastmod>" : '';

                return "<url><loc>{$url['loc']}</loc>{$lastmod}<priority>{$url['priority']}</priority></url>";
            })->implode('');

            return '<?xml version="1.0" encoding="UTF-8"?><urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">'.$items.'</urlset>';
        });

        return response($xml, 200)->header('Content-Type', 'text/xml');
    }
}
