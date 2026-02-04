<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\ProductSpecValue;
use Illuminate\Http\Request;

class ProductController extends Controller
{

    public function index(Request $request)
    {
        $query = Product::with('category', 'specValues.specification');
         if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }
        if ($request->filled('min_price')) {
            $query->where('price','>=',$request->min_price);
        }

        if ($request->filled('max_price')) {
            $query->where('price','<=',$request->max_price);
        }
        if ($request->filled('specs') && is_array($request->specs)) {
            foreach ($request->specs as $specId => $value) {
                $query->whereHas('specValues', function($q) use ($specId, $value){
                    $q->where('specification_id', $specId)->where('value', $value);
                });
            }
        }
        return $query->orderBy('created_at','desc')->paginate($request->get('per_page',10));

    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
         $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name'        => 'required|string|max:255',
            'description' => 'nullable|string',
            'price'       => 'required|numeric|min:0',
            'specs'       => 'nullable|array',
        ]);
        $product = Product::create($request->only('name', 'description', 'price', 'category_id', 'image'));
        if ($request->filled('specs')) {
            foreach ($request->specs as $specId => $value) {
                ProductSpecValue::create([
                    'product_id' => $product->id,
                    'specification_id' => $specId,
                    'value' => $value
                ]);
            }
        }

        return $product->load('specValues.specification','category');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $product = Product::with('category','specValues.specification')->findOrFail($id);
          return response()->json($product);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
         $product = Product::findOrFail($id);

        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name'        => 'required|string|max:255',
            'description' => 'nullable|string',
            'price'       => 'required|numeric|min:0',
            'specs'       => 'nullable|array',
        ]);

        $product->update($request->only('category_id','name','description','price'));
                $product->specValues()->delete();

        if ($request->filled('specs')) {
            foreach ($request->specs as $specId => $value) {
                ProductSpecValue::create([
                    'product_id' => $product->id,
                    'specification_id' => $specId,
                    'value' => $value
                ]);
            }
        }

        return $product->load('specValues.specification','category');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
         $product = Product::findOrFail($id);
        $product->delete();
        return response()->json(null, 204);
    }
}
