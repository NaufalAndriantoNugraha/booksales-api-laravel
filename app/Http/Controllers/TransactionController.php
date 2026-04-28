<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class TransactionController extends Controller
{
    public function index()
    {
        $transactions = Transaction::with(['user', 'book'])->get();
        if ($transactions->isEmpty()) {
            return response()->json([
                'success' => false,
                'message' => 'Resource data not found',
            ], 200);
        }
        return response()->json([
            'success' => true,
            'message' => 'Get all resources',
            'data' => $transactions,
        ], 200);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'book_id' => 'required|exists:books,id',
            'quantity' => 'required|integer|min:1',
        ]);
        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validations error',
                'data' => $validator->errors(),
            ], 422);
        }
        $uniqueCode = "ORD-" . strtoupper(uniqid());
        $user = auth('api')->user();
        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized',
            ], 401);
        }
        $book = Book::find($request->book_id);
        if ($book->stock < $request->quantity) {
            return response()->json([
                'success' => false,
                'message' => 'Stock barang tidak cukup'
            ], 400);
        }
        $totalAmount = $book->price * $request->quantity;
        $book->stock -= $request->quantity;
        $book->save();
        $transactions = Transaction::create([
            'order_number' => $uniqueCode,
            'customer_id' =>  $user->id,
            'book_id' => $request->book_id,
            'total_amount' => $totalAmount,
        ]);
        return response()->json([
            'success' => true,
            'message' => 'Transaction created successfully',
            'data' => $transactions,
        ], 201);
    }
}
