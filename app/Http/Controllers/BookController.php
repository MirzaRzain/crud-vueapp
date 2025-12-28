<?php

// app/Http/Controllers/BookController.php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;

class BookController extends Controller
{
    public function index()
    {
        return response()->json(Book::all()); // Mengembalikan semua buku dalam format JSON
    }

    public function store(Request $request)
    {
        $book = Book::create($request->all());
        return response()->json($book, 201); // Mengembalikan buku yang baru dibuat
    }

    public function show($id)
    {
        $book = Book::findOrFail($id);
        return response()->json($book); // Mengembalikan detail buku
    }

    public function update(Request $request, $id)
    {
        $book = Book::findOrFail($id);
        $book->update($request->all());
        return response()->json($book); // Mengembalikan buku yang sudah diperbarui
    }

    public function destroy($id)
    {
        $book = Book::findOrFail($id);
        $book->delete();
        return response()->json(null, 204); // Mengembalikan status 204 (no content) setelah penghapusan
    }
}
