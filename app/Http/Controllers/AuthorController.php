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
        return response()->json([
            'success' => true,
            'message' => 'Get all resources',
            'data' => Author::all(),
        ], 200);
    }
}
