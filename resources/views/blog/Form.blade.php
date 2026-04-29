<form action="" method="post" enctype="multipart/form-data">
    @csrf
    @method($post->id ? 'PATCH' : 'POST')

    <div class="form-card">

        {{-- Image --}}
        <div class="fgrp">
            <label class="flabel">Image de couverture</label>
            <div class="file-zone">
                <input type="file" name="image" accept="image/*" id="imageInput">
                <div class="file-zone-icon">🖼</div>
                <div class="file-zone-text">
                    <strong>Cliquez pour choisir</strong> ou glissez une image ici<br>
                    <small>JPG, PNG, WebP — max 2 Mo</small>
                </div>
            </div>
            @error('image')
                <div class="ferror">{{ $message }}</div>
            @enderror
        </div>

        <hr class="form-divider">

        {{-- Titre --}}
        <div class="fgrp">
            <label for="title" class="flabel">Titre de l'article</label>
            <input type="text" id="title" name="title" class="finput"
                   placeholder="Un titre accrocheur…"
                   value="{{ old('title', $post->title) }}">
            @error('title')
                <div class="ferror">{{ $message }}</div>
            @enderror
        </div>

        {{-- Slug --}}
        <div class="fgrp">
            <label for="slug" class="flabel">Slug (URL)</label>
            <input type="text" id="slug" name="slug" class="finput"
                   placeholder="mon-article-example"
                   value="{{ old('slug', $post->slug) }}">
            <div class="fhint">Généré automatiquement depuis le titre. Modifiable manuellement.</div>
            @error('slug')
                <div class="ferror">{{ $message }}</div>
            @enderror
        </div>

        <hr class="form-divider">

        {{-- Contenu --}}
        <div class="fgrp">
            <label for="content" class="flabel">Contenu</label>
            <textarea id="content" name="content" class="finput"
                      placeholder="Rédigez votre article ici…">{{ old('content', $post->content) }}</textarea>
            @error('content')
                <div class="ferror">{{ $message }}</div>
            @enderror
        </div>

        <hr class="form-divider">

        {{-- Catégorie + Tags --}}
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:1.5rem;">

            <div class="fgrp" style="margin-bottom:0">
                <label for="category_id" class="flabel">Catégorie</label>
                <select id="category_id" name="category_id" class="finput">
                    <option value="">— Choisir —</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}"
                            @selected(old('category_id', $post->category_id) == $cat->id)>
                            {{ $cat->name }}
                        </option>
                    @endforeach
                </select>
                @error('category_id')
                    <div class="ferror">{{ $message }}</div>
                @enderror
            </div>

            <div class="fgrp" style="margin-bottom:0">
                <label for="tags" class="flabel">Tags <small style="font-weight:400;color:var(--muted)">(Ctrl+clic pour plusieurs)</small></label>
                @php $tagsId = $post->exists ? $post->tags()->pluck('id') : collect(); @endphp
                <select id="tags" name="tags[]" class="finput" multiple>
                    @foreach($tags as $tag)
                        <option value="{{ $tag->id }}"
                            @selected($tagsId->contains($tag->id) || in_array($tag->id, old('tags', [])))>
                            {{ $tag->name }}
                        </option>
                    @endforeach
                </select>
                @error('tags')
                    <div class="ferror">{{ $message }}</div>
                @enderror
            </div>

        </div>

        <hr class="form-divider">

        <div style="display:flex;justify-content:flex-end;gap:.75rem;align-items:center;">
            <a href="{{ route('blog.index') }}" class="btn btn-outline">Annuler</a>
            <button type="submit" class="btn btn-primary">
                @if($post->id) Modifier l'article @else Publier l'article @endif
            </button>
        </div>

    </div>
</form>