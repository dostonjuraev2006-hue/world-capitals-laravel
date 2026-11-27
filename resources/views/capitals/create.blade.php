@extends('layouts.app')

@section('title', 'Добавить столицу')

@section('content')
    <h1 class="mb-4">Добавить столицу</h1>

    <form action="{{ route('capitals.store') }}" method="POST" enctype="multipart/form-data">
        @include('capitals._form')
    </form>
@endsection