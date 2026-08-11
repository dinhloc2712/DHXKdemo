<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post;

class SitemapController extends Controller
{
    public function index()
    {
        $posts = Post::where('status', 'published')->orderBy('updated_at', 'desc')->get();

        $content = '<?xml version="1.0" encoding="UTF-8"?>';
        $content .= "\n" . '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';

        // Homepage
        $content .= "\n  <url>";
        $content .= "\n    <loc>" . url('/') . "</loc>";
        $content .= "\n    <lastmod>" . now()->toAtomString() . "</lastmod>";
        $content .= "\n    <changefreq>daily</changefreq>";
        $content .= "\n    <priority>1.0</priority>";
        $content .= "\n  </url>";

        // Posts
        foreach ($posts as $post) {
            $lastMod = $post->updated_at ? $post->updated_at->toAtomString() : now()->toAtomString();
            $content .= "\n  <url>";
            $content .= "\n    <loc>" . url("/{$post->slug}") . "</loc>";
            $content .= "\n    <lastmod>{$lastMod}</lastmod>";
            $content .= "\n    <changefreq>weekly</changefreq>";
            $content .= "\n    <priority>0.8</priority>";
            $content .= "\n  </url>";
        }

        $content .= "\n" . '</urlset>';

        return response($content)->header('Content-Type', 'text/xml');
    }
}
