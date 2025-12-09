@extends('layouts.app')

@section('content')
    <div class="mb-4">
        <a href="{{ route('books.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded">Criar livro</a>
    </div>

    <table class="w-full bg-white rounded shadow">
        <thead>
            <tr>
                <th class="p-3 text-left">Título</th>
                <th class="p-3 text-left">Autor</th>
                <th class="p-3 text-left">Páginas</th>
                <th class="p-3 text-left">Ações</th>
            </tr>
        </thead>
        <tbody>
            @foreach($books as $book)
                <tr class="border-t">
                    <td class="p-3">{{ $book->title }}</td>
                    <td class="p-3">{{ $book->author->name ?? '—' }}</td>
                    <td class="p-3">{{ $book->pages }}</td>
                    <td class="p-3">
                        <a href="{{ route('books.show', $book) }}" class="text-blue-600 mr-2">Ver</a>
                        <a href="{{ route('books.edit', $book) }}" class="text-yellow-600 mr-2">Editar</a>
                        <form action="{{ route('books.destroy', $book) }}" method="POST" style="display:inline">
                            @csrf
                            @method('DELETE')
                            <button onclick="return confirm('Remover este livro?')" class="text-red-600">Remover</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="mt-4">
        {{ $books->links() }}
    </div>
@endsection
