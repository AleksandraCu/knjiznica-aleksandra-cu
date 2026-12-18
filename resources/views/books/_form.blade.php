<div class="fields">
    <div class="wide">
        <label for="title">Naslov</label>
        <input id="title" name="title" type="text" value="{{ old('title', $book->title) }}" @error('title') aria-invalid="true" aria-describedby="title-error" @enderror>
        @error('title') <small id="title-error" class="field-error">{{ $message }}</small> @enderror
    </div>
    <div class="wide">
        <label for="subtitle">Podnaslov</label>
        <input id="subtitle" name="subtitle" type="text" value="{{ old('subtitle', $book->subtitle) }}" @error('subtitle') aria-invalid="true" aria-describedby="subtitle-error" @enderror>
        @error('subtitle') <small id="subtitle-error" class="field-error">{{ $message }}</small> @enderror
    </div>
    <div>
        <label for="author_id">Avtor</label>
        <select id="author_id" name="author_id" @error('author_id') aria-invalid="true" aria-describedby="author_id-error" @enderror>
            <option value="">Izberite avtorja</option>
            @foreach ($authors as $author)
                <option value="{{ $author->id }}" @selected(old('author_id', $book->author_id) == $author->id)>{{ $author->first_name }} {{ $author->last_name }}</option>
            @endforeach
        </select>
        @error('author_id') <small id="author_id-error" class="field-error">{{ $message }}</small> @enderror
    </div>
    <div>
        <label for="isbn">ISBN</label>
        <input id="isbn" name="isbn" type="text" inputmode="numeric" value="{{ old('isbn', $book->isbn) }}" @error('isbn') aria-invalid="true" aria-describedby="isbn-error" @enderror>
        @error('isbn') <small id="isbn-error" class="field-error">{{ $message }}</small> @enderror
    </div>
    <div>
        <label for="language">Jezik</label>
        <select id="language" name="language" @error('language') aria-invalid="true" aria-describedby="language-error" @enderror>
            @foreach (__('knjiznica.jeziki', [], 'sl') as $language => $label)
                <option value="{{ $language }}" @selected(old('language', $book->language) === $language)>{{ $label }}</option>
            @endforeach
        </select>
        @error('language') <small id="language-error" class="field-error">{{ $message }}</small> @enderror
    </div>
    <div>
        <label for="published_at">Datum in čas izida (neobvezno)</label>
        <input id="published_at" name="published_at" type="datetime-local" value="{{ old('published_at', $book->published_at?->format('Y-m-d\TH:i')) }}" @error('published_at') aria-invalid="true" aria-describedby="published_at-error" @enderror>
        @error('published_at') <small id="published_at-error" class="field-error">{{ $message }}</small> @enderror
    </div>
    <div>
        <label for="pages">Število strani</label>
        <input id="pages" name="pages" type="number" value="{{ old('pages', $book->pages) }}" @error('pages') aria-invalid="true" aria-describedby="pages-error" @enderror>
        @error('pages') <small id="pages-error" class="field-error">{{ $message }}</small> @enderror
    </div>
    <div>
        <label for="copies">Število izvodov</label>
        <input id="copies" name="copies" type="number" value="{{ old('copies', $book->copies) }}" @error('copies') aria-invalid="true" aria-describedby="copies-error" @enderror>
        @error('copies') <small id="copies-error" class="field-error">{{ $message }}</small> @enderror
    </div>
    <div class="wide">
        <input type="hidden" name="is_available" value="0">
        <label for="is_available"><input id="is_available" name="is_available" type="checkbox" value="1" @checked(old('is_available', $book->is_available)) @error('is_available') aria-invalid="true" aria-describedby="is_available-error" @enderror> Na voljo za izposojo</label>
        @error('is_available') <small id="is_available-error" class="field-error">{{ $message }}</small> @enderror
    </div>
</div>
