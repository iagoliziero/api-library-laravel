@csrf

<div class="mb-4">
    <label class="block mb-1">Título</label>
    <input type="text" name="title" value="{{ old('title', $book->title ?? '') }}" class="w-full p-2 border rounded">
    @error('title') <div class="text-red-600 mt-1">{{ $message }}</div> @enderror
</div>

<div class="mb-4">
    <label class="block mb-1">Resumo</label>
    <textarea name="summary" class="w-full p-2 border rounded">{{ old('summary', $book->summary ?? '') }}</textarea>
    @error('summary') <div class="text-red-600 mt-1">{{ $message }}</div> @enderror
</div>

<div class="mb-4">
    <label class="block mb-1">Autor</label>
    <select name="author_id" class="w-full p-2 border rounded">
        <option value="">-- selecione --</option>
        @foreach($authors as $author)
            <option value="{{ $author->id }}" {{ (old('author_id', $book->author_id ?? '') == $author->id) ? 'selected' : '' }}>
                {{ $author->name }}
            </option>
        @endforeach
    </select>
    @error('author_id') <div class="text-red-600 mt-1">{{ $message }}</div> @enderror
</div>

<div class="mb-4">
    <label class="block mb-1">Páginas</label>
    <input type="number" name="pages" value="{{ old('pages', $book->pages ?? 0) }}" class="w-full p-2 border rounded">
    @error('pages') <div class="text-red-600 mt-1">{{ $message }}</div> @enderror
</div>

<div>
    <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded">Salvar</button>
    <a href="{{ route('books.index') }}" class="ml-2">Cancelar</a>
</div>
