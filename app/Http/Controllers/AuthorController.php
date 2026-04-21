<?php

namespace App\Http\Controllers;

use Database\Seeders\AuthorSeeder;
use Illuminate\Http\Request;
use Inertia\Inertia;
use App\Models\Author;

class AuthorController extends Controller
{
    public function index()
    {
        return Inertia::render('author', [
            'authors' => Author::All(),
        ]);
    }
}
