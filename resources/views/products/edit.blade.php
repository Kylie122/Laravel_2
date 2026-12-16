
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Product - CampusHub</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen">

    <nav class="bg-blue-700 text-white px-8 py-4 flex justify-between">
        <a href="/" class="text-2xl font-bold">CampusHub</a>
        <a href="/" class="hover:underline">Back to Home</a>
    </nav>

    <div class="max-w-2xl mx-auto mt-10 bg-white p-8 rounded-lg shadow">

        <h2 class="text-2xl font-bold mb-6">Edit Product</h2>

        @if ($errors->any())
            <div class="bg-red-100 text-red-700 p-3 rounded mb-4">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form action="{{ route('products.update', $product->id) }}"
              method="POST" enctype="multipart/form-data">

            @csrf
            @method('PUT')

            <label class="block font-semibold mb-2">Product Name</label>
            <input type="text" name="name"
                   value="{{ old('name', $product->name) }}"
                   class="w-full border p-3 rounded mb-4" required>

            <label class="block font-semibold mb-2">Category</label>
            <select name="category_id"
                    class="w-full border p-3 rounded mb-4" required>

                @foreach ($categories as $category)
                    <option value="{{ $category->id }}"
                        {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>

            <label class="block font-semibold mb-2">Description</label>
            <textarea name="description" rows="4"
                      class="w-full border p-3 rounded mb-4" required>{{ old('description', $product->description) }}</textarea>

            <label class="block font-semibold mb-2">Price (₱)</label>
            <input type="number" name="price" step="0.01" min="0"
                   value="{{ old('price', $product->price) }}"
                   class="w-full border p-3 rounded mb-4" required>

            <label class="block font-semibold mb-2">Current Image</label>

            @if ($product->image)
                <img src="{{ asset('storage/' . $product->image) }}"
                     class="w-40 h-40 object-cover rounded mb-4"
                     alt="Current product image">
            @else
                <p class="text-gray-500 mb-4">No image uploaded.</p>
            @endif

            <label class="block font-semibold mb-2">Replace Image (Optional)</label>
            <input type="file" name="image"
                   accept="image/jpeg,image/png,image/webp"
                   class="w-full border p-3 rounded mb-6">

            <button type="submit"
                    class="w-full bg-blue-700 text-white p-3 rounded font-semibold hover:bg-blue-800">
                Save Changes
            </button>

        </form>

    </div>

</body>
</html>
