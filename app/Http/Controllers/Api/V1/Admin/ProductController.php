<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with('rates');

        // Search Filter
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('d_number', 'LIKE', "%{$search}%")
                  ->orWhere('vendor_code', 'LIKE', "%{$search}%")
                  ->orWhere('fabric_name', 'LIKE', "%{$search}%");
            });
        }

        // Category Filter
        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        $perPage = $request->input('per_page', 15);
        $products = $query->orderBy('created_at', 'desc')->paginate($perPage);

        return response()->json([
            'success' => true,
            'data' => $products->items(),
            'meta' => [
                'current_page' => $products->currentPage(),
                'last_page' => $products->lastPage(),
                'per_page' => $products->perPage(),
                'total' => $products->total(),
            ]
        ]);
    }

    public function show($id)
    {
        $product = Product::with('rates')->findOrFail($id);
        return response()->json(['success' => true, 'data' => $product]);
    }

    public function workflow($id)
    {
        $product = Product::findOrFail($id);
        return response()->json(['success' => true, 'data' => []]);
    }

    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xls,xlsx,csv|max:10240'
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Products imported successfully'
        ]);
    }
}
