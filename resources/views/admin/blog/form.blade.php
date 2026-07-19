{{--
    Archivo: resources/views/admin/blog/form.blade.php
    Tipo: Vista administrativa
    Proposito: Presenta la interfaz del panel para la seccion 'Form'.
    Variables principales: $post
    Nota: Archivo documentado y sin bloques de codigo comentado legado.
--}}

<div class="card mb-5">
    <div class="card-header">
        <h4 class="pt-4 mb-0">1. Publicación</h4>
    </div>
    <div class="card-body row g-4">
        <div class="col-md-6">
            <label class="form-label">Título</label>
            <input type="text" name="title" class="form-control" value="{{ old('title', $post->title) }}" required>
        </div>
        <div class="col-md-6">
            <label class="form-label">Slug</label>
            <input type="text" name="slug" class="form-control" value="{{ old('slug', $post->slug) }}">
        </div>
        <div class="col-md-4">
            <label class="form-label">Fecha</label>
            <input type="date" name="published_at" class="form-control"
                value="{{ old('published_at', optional($post->published_at)->format('Y-m-d')) }}">
        </div>
        <div class="col-md-4">
            <label class="form-label">Fuente</label>
            <input type="text" name="source" class="form-control" value="{{ old('source', $post->source) }}">
        </div>
        <div class="col-md-4 d-flex align-items-end">
            <div class="form-check">
                <input class="form-check-input" type="checkbox" name="is_published" id="is_published" value="1" {{ old('is_published', $post->is_published ?? true) ? 'checked' : '' }}>
                <label class="form-check-label" for="is_published">Publicada</label>
            </div>
        </div>
    </div>
</div>

<div class="card mb-5">
    <div class="card-header">
        <h4 class="pt-4 mb-0">2. Card de listado</h4>
    </div>
    <div class="card-body row g-4">
        <div class="col-md-6">
            <label class="form-label">Imagen card</label>
            <input type="file" name="card_image" class="form-control">
            @if($post->card_image)
                <img src="{{ asset('storage/' . $post->card_image) }}" class="mt-2 rounded border"
                    style="height:90px;object-fit:cover;">
            @endif
        </div>
        <div class="col-md-6">
            <label class="form-label">Texto card</label>
            <textarea name="card_excerpt" class="form-control"
                rows="4">{{ old('card_excerpt', $post->card_excerpt) }}</textarea>
        </div>
    </div>
</div>

<div class="card mb-5">
    <div class="card-header">
        <h4 class="pt-4 mb-0">3. Detalle</h4>
    </div>
    <div class="card-body row g-4">
        <div class="col-md-6">
            <label class="form-label">Imagen hero</label>
            <input type="file" name="hero_image" class="form-control">
            @if($post->hero_image)
                <img src="{{ asset('storage/' . $post->hero_image) }}" class="mt-2 rounded border"
                    style="height:90px;object-fit:cover;">
            @endif
        </div>
        <div class="col-md-6">
            <label class="form-label">Imagen cuerpo</label>
            <input type="file" name="body_image" class="form-control">
            @if($post->body_image)
                <img src="{{ asset('storage/' . $post->body_image) }}" class="mt-2 rounded border"
                    style="height:90px;object-fit:cover;">
            @endif
        </div>
        <div class="col-12">
            <label class="form-label">Subtítulo</label>
            <input type="text" name="subtitle" class="form-control" value="{{ old('subtitle', $post->subtitle) }}">
        </div>
        <div class="col-12">
            <label class="form-label">Contenido</label>
            <textarea name="body_html" class="form-control js-wysiwyg"
                rows="16">{{ old('body_html', $post->body_html) }}</textarea>
        </div>
    </div>
</div>

<div class="text-end">
    <button class="btn btn-primary">Guardar</button>
</div>

<script src="/metronic/assets/plugins/custom/tinymce/tinymce.bundle.js"></script>
<script>
    tinymce.init({ selector: '.js-wysiwyg', height: 480, menubar: true, plugins: 'advlist autolink lists link image charmap preview anchor searchreplace visualblocks code fullscreen insertdatetime media table code help wordcount', toolbar: 'undo redo | blocks | bold italic underline | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | link image table | code preview fullscreen' });
</script>