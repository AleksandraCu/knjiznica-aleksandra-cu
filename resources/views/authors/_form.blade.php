<div class="fields">
    <div>
        <label for="first_name">Ime</label>
        <input id="first_name" name="first_name" type="text" autocomplete="given-name" value="{{ old('first_name', $author->first_name) }}" @error('first_name') aria-invalid="true" aria-describedby="first_name-error" @enderror>
        @error('first_name') <small id="first_name-error" class="field-error">{{ $message }}</small> @enderror
    </div>
    <div>
        <label for="last_name">Priimek</label>
        <input id="last_name" name="last_name" type="text" autocomplete="family-name" value="{{ old('last_name', $author->last_name) }}" @error('last_name') aria-invalid="true" aria-describedby="last_name-error" @enderror>
        @error('last_name') <small id="last_name-error" class="field-error">{{ $message }}</small> @enderror
    </div>
    <div>
        <label for="email">E-naslov</label>
        <input id="email" name="email" type="email" autocomplete="email" value="{{ old('email', $author->email) }}" @error('email') aria-invalid="true" aria-describedby="email-error" @enderror>
        @error('email') <small id="email-error" class="field-error">{{ $message }}</small> @enderror
    </div>
    <div>
        <label for="birth_year">Leto rojstva</label>
        <input id="birth_year" name="birth_year" type="number" value="{{ old('birth_year', $author->birth_year) }}" @error('birth_year') aria-invalid="true" aria-describedby="birth_year-error" @enderror>
        @error('birth_year') <small id="birth_year-error" class="field-error">{{ $message }}</small> @enderror
    </div>
    <div class="wide">
        <label for="bio">Biografija</label>
        <textarea id="bio" name="bio" rows="5" @error('bio') aria-invalid="true" aria-describedby="bio-error" @enderror>{{ old('bio', $author->bio) }}</textarea>
        @error('bio') <small id="bio-error" class="field-error">{{ $message }}</small> @enderror
    </div>
    <div class="wide">
        <input type="hidden" name="is_active" value="0">
        <label for="is_active"><input id="is_active" name="is_active" type="checkbox" value="1" @checked(old('is_active', $author->is_active)) @error('is_active') aria-invalid="true" aria-describedby="is_active-error" @enderror> Aktiven</label>
        @error('is_active') <small id="is_active-error" class="field-error">{{ $message }}</small> @enderror
    </div>
</div>
