<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;
use App\Models\Book;

class BookController extends Controller
{
    public function index()
    {
        // return Inertia::render('books', [
        //     'books' => Book::all(),
        // ]);
        return response()->json([
            'success' => true,
            'message' => 'Get all resources',
            'data' => Book::all(),
        ], 200);
    }
}
