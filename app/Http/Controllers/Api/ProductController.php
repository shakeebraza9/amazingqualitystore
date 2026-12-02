<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;
class ProductController extends Controller
{
public function popular()
    {
        $products = Product::where('is_popular', 1)
            ->where('is_enable', 1)
            ->latest()
            ->take(12)
            ->get();

        return response()->json([
            'status' => true,
            'data'   => $products
        ]);
    }


    public function search(Request $request)
    {
        $search = $request->query('title'); // GET parameter se title lena

        if (!$search) {
            return response()->json([
                'status' => false,
                'message' => 'title query parameter is required'
            ], 400);
        }

        $products = Product::where('title', 'LIKE', "%{$search}%")
            ->where('is_enable', 1)
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json([
            'status' => true,
            'data'   => $products
        ]);
    }
}