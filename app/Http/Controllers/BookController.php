<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;
use App\Models\Book;

class BookController extends Controller
{
    public function index()
    {
        return Inertia::render('books', [
            'books' => Book::all(),
        ]);
    }
}
