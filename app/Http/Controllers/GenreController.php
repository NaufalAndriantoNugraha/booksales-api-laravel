<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Genre;
use Inertia\Inertia;

class GenreController extends Controller
{
    public function index()
    {
        // return Inertia::render('genres', [
        //     'genres' => Genre::all()
        // ]);
        return response()->json([
            'success' => true,
            'message' => 'Get all resources',
            'data' => Genre::all(),
        ], 200);
    }
}
