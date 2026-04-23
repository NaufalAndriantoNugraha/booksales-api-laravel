<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Genre;
use Illuminate\Support\Facades\Validator;

class GenreController extends Controller
{
    public function index()
    {
        $genres = Genre::all();
        if ($genres->isEmpty()) {
            return response()->json([
                'success' => true,
                'message' => 'Resource is empty'
            ], 200);
        }
        return response()->json([
            'success' => true,
            'message' => 'Get all resources',
            'data' => $genres,
        ], 200);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name'        => 'required|string|max:100|unique:genres,name',
            'description' => 'required|string',
        ]);
        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors(),
            ], 422);
        }
        $genre = Genre::create([
            'name'        => $request->name,
            'description' => $request->description,
        ]);
        return response()->json([
            'success' => true,
            'message' => 'Resource added successfully',
            'data'    => $genre,
        ], 201);
    }
}
