<?php

namespace App\Http\Controllers;

use App\Models\Specification;
use Illuminate\Http\Request;

class SpecificationController extends Controller
{
    public function index()
    {
        return Specification::with('category')->get();
    }
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'type' => 'required|string|max:100',
        ]);

        $specification = Specification::create($request->only('name', 'category_id', 'type'));

        return response()->json($specification, 201);
    }
    public function show(string $id)
    {
        $specification = Specification::with('category', 'specValues')->findOrFail($id);
        return response()->json($specification);
    }
    public function update(Request $request, string $id)
    {
        $specification = Specification::findOrFail($id);
        $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'type' => 'required|string|max:100',
        ]);
        $specification->update($request->only('name', 'category_id', 'type'));
        return response()->json($specification);
    }
    
    public function destroy(string $id)
    {
        $specification = Specification::findOrFail($id);
        $specification->delete();
        return response()->json(null, 204);
    }
}
