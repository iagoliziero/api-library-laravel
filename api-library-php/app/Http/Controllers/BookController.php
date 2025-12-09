<?php

namespace App\Http\Controllers;


use App\Models\Book;
use App\Models\Author;
use Illuminate\Http\Request;

class BookController extends Controller
{
    // exibe lista de livros
    public function index()
    {
        $books = Book::with('author')->paginate(10);
        return view('books.index', compact('books'));
    }

    // mostra formulário para criar
    public function create()
    {
        $authors = Author::all();
        return view('books.create', compact('authors'));
    }

    // armazena novo livro
    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'summary' => 'nullable|string',
            'author_id' => 'required|exists:authors,id',
            'pages' => 'required|integer|min:0',
        ]);

        Book::create($data);

        return redirect()->route('books.index')->with('success', 'Livro criado com sucesso.');
    }

    // mostra um livro
    public function show(Book $book)
    {
        $book->load('author');
        return view('books.show', compact('book'));
    }

    // mostra formulário de edição
    public function edit(Book $book)
    {
        $authors = Author::all();
        return view('books.edit', compact('book', 'authors'));
    }

    // atualiza o livro
    public function update(Request $request, Book $book)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'summary' => 'nullable|string',
            'author_id' => 'required|exists:authors,id',
            'pages' => 'required|integer|min:0',
        ]);

        $book->update($data);

        return redirect()->route('books.index')->with('success', 'Livro atualizado com sucesso.');
    }

    // deleta o livro
    public function destroy(Book $book)
    {
        $book->delete();
        return redirect()->route('books.index')->with('success', 'Livro removido.');
    }
}
