<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function dashboard()
    {
        $totalProducts = Product::count();
        $pendingUsers = User::where('status', 0)->count();
        
        return response()->json([
            'success' => true,
            'data' => [
                'stats' => [
                    'totalProducts' => $totalProducts,
                    'pendingVerifications' => $pendingUsers,
                ]
            ]
        ]);
    }
}
