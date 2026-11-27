@extends('layouts.app')

@section('title', 'Известные столицы мира')

@section('content')
    <h1 class="text-center mb-4">Известные столицы мира</h1>

<div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 row-cols-xl-5 g-4 justify-content-center">
    @forelse ($capitals as $capital)
        <div class="col">
            <article class="capital-card">
                <div class="capital-card__media">
                    <span class="capital-card__badge">Столица</span>
                    <img src="{{ asset('storage/' . $capital->image) }}"
                         class="capital-card__img" alt="{{ $capital->name }}">
                </div>

                <div class="capital-card__body">
                    <h5 class="capital-card__title">{{ $capital->name_ru ?? $capital->name }}</h5>
                    <div class="capital-card__country">
                        {{ $capital->country_code }} {{ $capital->country_ru ?? $capital->country }}
                    </div>
                    <p class="capital-card__text">
                        Население: {{ $capital->population_formatted }}<br>
                        {{ $capital->description }}
                    </p>

                    <div class="capital-card__actions">
                        <a href="{{ route('capitals.show', $capital) }}"
                           class="capital-card__btn capital-card__btn--main">Подробнее</a>

                        <a href="{{ route('capitals.edit', $capital) }}"
                           class="capital-card__btn capital-card__btn--icon" title="Изменить">
                            <i class="fa-solid fa-pen"></i>
                        </a>

                        <form action="{{ route('capitals.destroy', $capital) }}" method="POST"
                              class="capital-card__form"
                              onsubmit="return confirm('Удалить {{ $capital->name }}?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="capital-card__btn capital-card__btn--icon" title="Удалить">
                                <i class="fa-solid fa-trash"></i>
                            </button>
                        </form>
                    </div>
                </div>
            </article>
        </div>
    @empty
        <p class="text-center">Пока нет ни одной столицы. Нажмите «Добавить».</p>
    @endforelse
</div>
@endsection