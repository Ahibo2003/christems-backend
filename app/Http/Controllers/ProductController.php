<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;
use App\Http\Resources\ProductResource;
use App\Http\Resources\CategoryResource;

class ProductController extends Controller
{
    public function categoryProducts($categoryId)
    {
        $category = Category::with('products')->findOrFail($categoryId);
        return response()->json([
            'category' => new CategoryResource($category),
            'products' => ProductResource::collection($category->products),
        ]);
    }

    public function index(Request $request)
    {
        $query = Product::with('category');

        if ($request->filled('category') && $request->category !== 'all') {
            $query->whereHas('category', function ($q) use ($request) {
                $q->where('slug', $request->category);
            });
        }

        return response()->json(ProductResource::collection($query->get()));
    }

    public function show(Request $request, $id)
    {
        $product = Product::with('category')->findOrFail($id);
        return response()->json(new ProductResource($product));
    }

    public function search(Request $request)
    {
        $query = $request->input('query');
        $products = Product::where('name', 'like', "%{$query}%")
            ->orWhere('description', 'like', "%{$query}%")
            ->with('category')
            ->get();
        return response()->json(ProductResource::collection($products));
    }

    public function featuredProducts(Request $request)
    {
        $products = Product::where('is_featured', true)->with('category')->get();
        return response()->json(ProductResource::collection($products));
    }

    // إضافة منتج جديد (للأدمن)
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric',
            'old_price' => 'nullable|numeric',
            'category_id' => 'required|exists:categories,id',
            'image' => 'nullable|string',
            'Stock_quantity' => 'nullable|integer',
            'is_featured' => 'nullable|boolean',
        ]);

        $product = Product::create($validated);

        return response()->json(new ProductResource($product), 201);
    }

    // تعديل منتج موجود (للأدمن)
    public function update(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        $validated = $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'sometimes|required|numeric',
            'old_price' => 'nullable|numeric',
            'category_id' => 'sometimes|required|exists:categories,id',
            'image' => 'nullable|string',
            'Stock_quantity' => 'nullable|integer',
            'is_featured' => 'nullable|boolean',
        ]);

        $product->update($validated);

        return response()->json(new ProductResource($product));
    }

    // حذف منتج (للأدمن)
    public function destroy($id)
    {
        $product = Product::findOrFail($id);
        $product->delete();

        return response()->json(['message' => 'Product deleted successfully']);
    }
}
