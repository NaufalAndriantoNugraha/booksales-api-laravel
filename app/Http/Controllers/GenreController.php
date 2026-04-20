<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Genre;
use Inertia\Inertia;

class GenreController extends Controller
{
    public function index() {
        $genre = new Genre();
        return Inertia::render('genres', [
            'genres' => $genre->getGenres(),
        ]);
    }
}
