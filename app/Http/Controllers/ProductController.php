<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    // Display all available products
    public function index(Request $request)
    {
        $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'category' => ['nullable', 'integer'],
        ]);

        $query = Product::with(['user', 'category'])
            ->where('status', 'available');

        // Search by product name or description
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                ->orWhere('description', 'like', "%{$search}%");
            });
        }

        // Filter by category
        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        $products = $query->latest()->get();

        $categories = Category::all();

        return view('welcome', compact('products', 'categories'));
    }

    // Show create product form
    public function create()
    {
        $categories = Category::all();

        return view('products.create', compact('categories'));
    }

    // Save a new product
    public function store(Request $request)
    {
        $validated = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:2000'],
            'price' => ['required', 'numeric', 'min:0', 'max:99999999'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('products', 'public');
        }

        $product = new Product($validated);
        $product->user_id = Auth::id();
        $product->save();

        return redirect('/')->with('success', 'Product posted successfully!');
    }

    // Show edit product form
    public function edit(Product $product)
    {
        $this->authorizeOwner($product);

        $categories = Category::all();

        return view('products.edit', compact('product', 'categories'));
    }

    // Update product
    public function update(Request $request, Product $product)
    {
        $this->authorizeOwner($product);

        $validated = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:2000'],
            'price' => ['required', 'numeric', 'min:0', 'max:99999999'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        if ($request->hasFile('image')) {
            if ($product->image) {
                Storage::disk('public')->delete($product->image);
            }

            $validated['image'] = $request->file('image')->store('products', 'public');
        }

        $product->update($validated);

        return redirect('/')->with('success', 'Product updated successfully!');
    }

    // Delete product
    public function destroy(Product $product)
    {
        $this->authorizeOwner($product);

        if ($product->image) {
            Storage::disk('public')->delete($product->image);
        }

        $product->delete();

        return redirect('/')->with('success', 'Product deleted successfully!');
    }

    // Mark a product as sold
    public function markAsSold(Product $product)
    {
        $this->authorizeOwner($product);

        $product->update([
            'status' => 'sold',
        ]);

        return redirect('/')->with('success', 'Product marked as sold!');
    }

    // Only the owner may change a product; log blocked attempts
    private function authorizeOwner(Product $product): void
    {
        if ($product->user_id !== Auth::id()) {
            Log::warning('Blocked access to another user\'s product', [
                'user_id' => Auth::id(),
                'product_id' => $product->id,
                'ip' => request()->ip(),
            ]);

            abort(403);
        }
    }
}
