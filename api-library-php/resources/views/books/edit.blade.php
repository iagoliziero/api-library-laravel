@extends('layouts.app')

@section('content')
    <h2 class="text-2xl mb-4">Editar livro</h2>

    <form action="{{ route('books.update', $book) }}" method="POST">
        @method('PUT')
        @include('books._form')
    </form>
@endsection
