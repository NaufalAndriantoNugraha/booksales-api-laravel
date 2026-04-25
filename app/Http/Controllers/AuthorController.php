<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Author;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;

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

    public function show(string $id)
    {
        $author = Author::find($id);
        if (!$author) {
            return response()->json([
                'success' => false,
                'message' => 'Resource not found'
            ], 404);
        }
        return response()->json([
            'success' => true,
            'message' => 'Get detail all resource',
            'data' => $author,
        ]);
    }

    public function update(Request $request, string $id)
    {
        $author = Author::find($id);
        if (!$author) {
            return response()->json([
                'success' => false,
                'message' => 'Resource not found',
            ], 404);
        }
        $validator = Validator::make($request->all(), [
            'name'  => 'required|string|max:100',
            'bio'   => 'required|string',
            'photo' => 'nullable|image|mimes:jpeg,jpg,png|max:2048',
        ]);
        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors(),
            ], 422);
        }
        $data = [
            'name' => $request->name,
            'bio'  => $request->bio,
        ];
        if ($request->hasFile('photo')) {
            $image = $request->file('photo');
            $image->store('authors', 'public');
            if ($author->photo) {
                Storage::disk('public')->delete('authors/' . $author->photo);
            }
            $data['photo'] = $image->hashName();
        }
        $author->update($data);
        return response()->json([
            'success' => true,
            'message' => 'Resource updated successfully',
            'data'    => $author,
        ], 200);
    }

    public function destroy(string $id)
    {
        $author = Author::find($id);
        if (!$author) {
            return response()->json([
                'success' => false,
                'message' => 'Resource not found',
            ], 404);
        }
        $author->delete();
        return response()->json([
            'success' => true,
            'message' => 'Resource deleted successfully',
        ], 200);
    }
}
