@extends('layouts.app')

@section('content')
    <h2 class="text-2xl mb-4">{{ $book->title }}</h2>

    <div class="bg-white p-4 rounded shadow">
        <p><strong>Autor:</strong> {{ $book->author->name ?? '—' }}</p>
        <p><strong>Páginas:</strong> {{ $book->pages }}</p>
        <p class="mt-4">{{ $book->summary }}</p>
    </div>

    <div class="mt-4">
        <a href="{{ route('books.edit', $book) }}" class="bg-yellow-500 px-3 py-1 rounded">Editar</a>
        <a href="{{ route('books.index') }}" class="ml-2">Voltar</a>
    </div>
@endsection
