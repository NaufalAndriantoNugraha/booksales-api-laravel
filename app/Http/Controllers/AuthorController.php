<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Author;
use Illuminate\Support\Facades\Validator;

class AuthorController extends Controller
{
    public function index()
    {
        $authors = Author::all();
        if ($authors->isEmpty()) {
            return response()->json([
                'success' => true,
                'message' => 'Resource is empty'
            ]);
        }
        return response()->json([
            'success' => true,
            'message' => 'Get all resources',
            'data' => $authors,
        ], 200);
    }
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name'  => 'required|string|max:100',
            'bio'   => 'required|string',
            'photo' => 'required|image|mimes:jpeg,jpg,png|max:2048',
        ]);
        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors(),
            ], 422);
        }
        $image = $request->file('photo');
        $image->store('authors', 'public');
        $author = Author::create([
            'name'  => $request->name,
            'bio'   => $request->bio,
            'photo' => $image->hashName(),
        ]);
        return response()->json([
            'success' => true,
            'message' => 'Resource added successfully',
            'data'    => $author,
        ], 201);
    }
}
