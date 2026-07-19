<?php

namespace App\Http\Controllers;

use App\Models\BlogPost;
use App\Models\BlogSetting;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

/**
 * Gestiona publicaciones y configuración del blog en administración.
 */
class BlogController extends Controller
{
    /**
     * Lista publicaciones del blog.
     */
    public function index(): View
    {
        $posts = BlogPost::orderByDesc('published_at')->orderByDesc('id')->get();
        return view('admin.blog.index', compact('posts'));
    }

    /**
     * Muestra el formulario de creación de una publicación.
     */
    public function create(): View
    {
        $post = new BlogPost(['is_published' => true]);
        return view('admin.blog.create', compact('post'));
    }

    /**
     * Crea una publicación de blog.
     *
     * @param Request $request Datos del formulario.
     */
    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $post = BlogPost::create($data);
        return redirect()->route('admin.blog.edit', $post)->with('ok', 'Entrada creada');
    }

    /**
     * Muestra el formulario de edición de una publicación.
     *
     * @param BlogPost $blog Publicación a editar.
     */
    public function edit(BlogPost $blog): View
    {
        $post = $blog;
        return view('admin.blog.edit', compact('post'));
    }

    /**
     * Actualiza una publicación existente.
     *
     * @param Request $request Datos del formulario.
     * @param BlogPost $blog Publicación a actualizar.
     */
    public function update(Request $request, BlogPost $blog): RedirectResponse
    {
        $blog->update($this->validated($request, $blog));
        return back()->with('ok', 'Entrada actualizada');
    }

    /**
     * Elimina una publicación del blog.
     *
     * @param BlogPost $blog Publicación a eliminar.
     */
    public function destroy(BlogPost $blog): RedirectResponse
    {
        $blog->delete();
        return back()->with('ok', 'Entrada eliminada');
    }

    /**
     * Muestra el formulario de configuración del encabezado del blog.
     */
    public function settingsEdit(): View
    {
        $settings = BlogSetting::firstOrCreate([], [
            'title' => 'Conoce las últimas noticias',
            'highlight' => 'sobre Yucatán',
        ]);
        return view('admin.blog.settings', compact('settings'));
    }

    /**
     * Actualiza la configuración del encabezado del blog.
     *
     * @param Request $request Datos del formulario.
     */
    public function settingsUpdate(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'title' => ['nullable', 'string', 'max:255'],
            'highlight' => ['nullable', 'string', 'max:255'],
        ]);
        BlogSetting::firstOrCreate([])->update($data);
        return back()->with('ok', 'Encabezado actualizado');
    }

    /**
     * Valida y normaliza los datos de una publicación.
     *
     * @param Request $request Datos del formulario.
     * @param BlogPost|null $post Publicación existente cuando aplica.
     * @return array<string, mixed>
     */
    private function validated(Request $request, ?BlogPost $post = null): array
    {
        $slug = Str::slug($request->input('slug') ?: $request->input('title')) ?: 'blog-'.Str::lower(Str::random(8));
        validator(['slug' => $slug], ['slug' => [Rule::unique('blog_posts', 'slug')->ignore($post?->id)]])->validate();
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255'],
            'card_excerpt' => ['nullable', 'string'],
            'subtitle' => ['nullable', 'string', 'max:255'],
            'source' => ['nullable', 'string', 'max:255'],
            'body_html' => ['nullable', 'string'],
            'published_at' => ['nullable', 'date'],
            'is_published' => ['nullable', 'boolean'],
            'card_image' => ['nullable', 'image', 'max:4096'],
            'hero_image' => ['nullable', 'image', 'max:4096'],
            'body_image' => ['nullable', 'image', 'max:4096'],
        ]);
        $data['slug'] = $slug;
        $data['is_published'] = $request->boolean('is_published');
        foreach (['card_image', 'hero_image', 'body_image'] as $field) {
            if ($request->hasFile($field)) {
                $data[$field] = $request->file($field)->store('blog', 'public');
            } else {
                unset($data[$field]);
            }
        }
        return $data;
    }
}
