@extends('layouts.app')

@section('title', $capital->name)

@section('content')
    <a href="{{ route('capitals.index') }}" class="btn btn-link mb-3">← К списку</a>

    <div class="row g-4">
        <div class="col-md-6">
            <img src="{{ asset('storage/' . $capital->image) }}"
                 class="img-fluid rounded" alt="{{ $capital->name }}">
        </div>
        <div class="col-md-6">
            <h1>{{ $capital->name }}</h1>
            <p class="lead"><b>{{ $capital->country_code }}</b> {{ $capital->country }}</p>
            <p><b>Население:</b> {{ $capital->population_formatted }}</p>
            @if ($capital->founded_at)
                <p><b>Дата основания:</b> {{ $capital->founded_at_formatted }}</p>
            @endif
            <p>{{ $capital->description }}</p>

            <div class="d-flex gap-2 mt-4">
                <a href="{{ route('capitals.edit', $capital) }}" class="btn btn-outline-secondary">Изменить</a>
                <form action="{{ route('capitals.destroy', $capital) }}" method="POST"
                      onsubmit="return confirm('Удалить {{ $capital->name }}?')">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-outline-danger">Удалить</button>
                </form>
            </div>
        </div>
    </div>
@endsection