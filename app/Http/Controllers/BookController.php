<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Book;

class BookController extends Controller
{
    public function index()
    {
        // Ambil semua data buku beserta relasi author & genre
        $books = Book::with(['author', 'genre'])->get();

        // Kirim data ke view resources/views/books/index.blade.php
        return view('book', compact('books'));
    }
}