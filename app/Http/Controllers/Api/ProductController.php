<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with(['user', 'category'])
            ->where('status', 'available');

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        $products = $query->latest()->get()->map(function ($product) {
            $product->image_url = $product->image
                ? asset('storage/' . $product->image)
                : null;

            return $product;
        });

        return response()->json([
            'success' => true,
            'message' => 'Products retrieved successfully.',
            'products' => $products
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
        ]);

        $imagePath = null;

        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('products', 'public');
        }

        $product = $request->user()->products()->create([
            'category_id' => $validated['category_id'],
            'name' => $validated['name'],
            'description' => $validated['description'],
            'price' => $validated['price'],
            'image' => $imagePath,
            'status' => 'available',
        ]);

        $product->load(['user', 'category']);
        $product->image_url = $product->image
            ? asset('storage/' . $product->image)
            : null;

        return response()->json([
            'success' => true,
            'message' => 'Product created successfully.',
            'product' => $product,
        ], 201);
    }

    public function show(Product $product)
    {
        $product->load(['user', 'category']);

        $product->image_url = $product->image
            ? asset('storage/' . $product->image)
            : null;

        return response()->json([
            'success' => true,
            'message' => 'Product details retrieved successfully.',
            'product' => $product
        ]);
    }

    public function update(Request $request, Product $product)
    {
        abort_unless(
            $product->user_id === $request->user()->id,
            403,
            'You cannot edit this product.'
        );

        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
        ]);

        if ($request->hasFile('image')) {
            if ($product->image) {
                Storage::disk('public')->delete($product->image);
            }

            $validated['image'] = $request->file('image')
                ->store('products', 'public');
        }

        $product->update($validated);

        $product->load(['user', 'category']);
        $product->image_url = $product->image
            ? asset('storage/' . $product->image)
            : null;

        return response()->json([
            'success' => true,
            'message' => 'Product updated successfully.',
            'product' => $product,
        ]);
    }

    public function destroy(Request $request, Product $product)
    {
        abort_unless(
            $product->user_id === $request->user()->id ||
            $request->user()->role === 'admin',
            403,
            'You cannot delete this product.'
        );

        if ($product->image) {
            Storage::disk('public')->delete($product->image);
        }

        $product->delete();

        return response()->json([
            'success' => true,
            'message' => 'Product deleted successfully.',
        ]);
    }
}
