<?php

namespace App\Http\Controllers\Storefront;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('q', '');

        $products = collect();
        if (strlen($search) >= 2) {
            $products = Product::with('category')
                ->where('is_active', true)
                ->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('description', 'like', "%{$search}%");
                })
                ->paginate(12)
                ->appends(['q' => $search]);
        }

        return view('storefront.search', compact('products', 'search'));
    }
}
