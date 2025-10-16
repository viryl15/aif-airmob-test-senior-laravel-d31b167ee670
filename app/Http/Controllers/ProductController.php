<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProductController extends Controller
{
    // /api/products/sorted
    public function sorted(Request $request)
    {
        $data = $request->validate([
            'orderBy' => 'sometimes|in:price,name,created_at',
            'order' => 'sometimes|in:asc,desc',
        ]);

        $orderBy = $data['orderBy'] ?? 'price';
        $order = $data['order'] ?? 'asc';

        $products = \App\Models\Product::orderBy($orderBy, $order)->get();

        return response()->json($products);
    }

    // /api/products/recent (filtre + pagination)
    public function recent(Request $request)
    {
        $data = $request->validate([
            'name' => 'sometimes|string',
            'priceMin' => 'sometimes|numeric',
            'priceMax' => 'sometimes|numeric',
            'page' => 'sometimes|integer|min:1',
            'limit' => 'sometimes|integer|min:1|max:100',
        ]);

        $query = \App\Models\Product::query();

        if (isset($data['name'])) {
            $query->where('name', 'like', '%' . $data['name'] . '%');
        }
        if (isset($data['priceMin'])) {
            $query->where('price', '>=', $data['priceMin']);
        }
        if(isset($data['priceMax'])){
            $query->where('price', '<=', $data['priceMax']);
        }

        $limit = $data['limit'] ?? 10;
        $page  = $data['page']  ?? 1;

        $products = $query->latest()->paginate($limit, ['*'], 'page', $page);

        return response()->json($products);
    }
}
