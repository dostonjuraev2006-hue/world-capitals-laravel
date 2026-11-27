@extends('layouts.app')

@section('title', 'Редактирование: ' . $capital->name)

@section('content')
    <h1 class="mb-4">Редактирование: {{ $capital->name }}</h1>

    <form action="{{ route('capitals.update', $capital) }}" method="POST" enctype="multipart/form-data">
        @method('PUT')
        @include('capitals._form')
    </form>
@endsection
