@extends('layouts.app')

@section('content')
    <h2 class="text-2xl mb-4">Criar livro</h2>

    <form action="{{ route('books.store') }}" method="POST">
        @include('books._form')
    </form>
@endsection
