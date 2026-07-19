<?php

namespace App\Http\Controllers;

use App\Models\BlogPost;
use App\Models\BlogSetting;
use Illuminate\Contracts\View\View;

/**
 * Entrega vistas públicas del blog.
 */
class BlogFrontController extends Controller
{
    /**
     * Muestra el listado público de publicaciones.
     */
    public function index(): View
    {
        $settings = BlogSetting::first();
        $posts = BlogPost::where('is_published', true)->orderByDesc('published_at')->orderByDesc('id')->get();
        return view('blog', compact('settings', 'posts'));
    }

    /**
     * Muestra el detalle de una publicación pública por slug.
     *
     * @param string $slug Identificador amigable de la publicación.
     */
    public function show(string $slug): View
    {
        $post = BlogPost::where('slug', $slug)->where('is_published', true)->firstOrFail();
        $prev = BlogPost::where('is_published', true)->where('published_at', '<', $post->published_at)->orderByDesc('published_at')->first();
        $next = BlogPost::where('is_published', true)->where('published_at', '>', $post->published_at)->orderBy('published_at')->first();
        return view('blog-article', compact('post', 'prev', 'next'));
    }
}
