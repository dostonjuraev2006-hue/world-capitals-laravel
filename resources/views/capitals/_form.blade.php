
@csrf

<div class="mb-3 position-relative">
    <label for="name" class="form-label">Название столицы</label>

    <input
        type="text"
        id="name"
        name="name"
        required
        maxlength="255"
        autocomplete="off"
        data-catalog-url="{{ route('capitals.catalog') }}"
        class="form-control @error('name') is-invalid @enderror"
        value="{{ old('name', $capital->name ?? '') }}"
        placeholder="Начни вводить название столицы..."
    >

    <div id="capital-suggestions" class="capital-suggestions"></div>

    @error('name')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="row">
    <div class="col-md-8 mb-3">
        <label for="country" class="form-label">Страна</label>

        <input
            type="text"
            id="country"
            name="country"
            required
            maxlength="255"
            readonly
            class="form-control @error('country') is-invalid @enderror"
            value="{{ old('country', $capital->country ?? '') }}"
        >

        @error('country')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-4 mb-3">
        <label for="country_code" class="form-label">Код страны</label>

        <input
            type="text"
            id="country_code"
            name="country_code"
            required
            minlength="2"
            maxlength="2"
            readonly
            class="form-control @error('country_code') is-invalid @enderror"
            value="{{ old('country_code', $capital->country_code ?? '') }}"
        >

        @error('country_code')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>

<div class="row">
    <div class="col-md-6 mb-3">
        <label for="population" class="form-label">Население (млн чел.)</label>

        <input
            type="number"
            id="population"
            name="population"
            required
            step="0.1"
            min="0.1"
            max="100"
            class="form-control @error('population') is-invalid @enderror"
            value="{{ old('population', $capital->population ?? '') }}"
        >

        @error('population')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6 mb-3">
        <label for="founded_at" class="form-label">Дата основания</label>

        <input
            type="date"
            id="founded_at"
            name="founded_at"
            max="{{ date('Y-m-d') }}"
            class="form-control @error('founded_at') is-invalid @enderror"
            value="{{ old('founded_at', isset($capital) ? $capital->founded_at?->format('Y-m-d') : '') }}"
        >

        @error('founded_at')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>

<div class="mb-3">
    <label for="description" class="form-label">Описание</label>

    <textarea
        id="description"
        name="description"
        rows="4"
        required
        maxlength="1000"
        class="form-control @error('description') is-invalid @enderror"
    >{{ old('description', $capital->description ?? '') }}</textarea>

    @error('description')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="image" class="form-label">Фото</label>

    <input
        type="file"
        id="image"
        name="image"
        accept="image/*"
        class="form-control @error('image') is-invalid @enderror"
    >

    @error('image')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror

    @if (!empty($capital->image))
        <img
            src="{{ asset('storage/' . $capital->image) }}"
            class="img-thumbnail mt-2"
            width="200"
            alt=""
        >

        <div class="form-text">
            Чтобы оставить текущее фото, не выбирайте файл.
        </div>
    @endif
</div>

<button type="submit" class="btn btn-dark">Сохранить</button>
<a href="{{ route('capitals.index') }}" class="btn btn-outline-secondary">Отмена</a>
