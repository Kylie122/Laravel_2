<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Product - CampusHub</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="{{ asset('css/campushub.css') }}">
</head>
<body class="ch-shell min-h-screen">

    <nav class="ch-nav">
        <a href="/" class="ch-brand">CampusHub</a>
        <a href="/" class="ch-nav-link">Back to Home</a>
    </nav>

    <div class="ch-panel ch-auth-panel max-w-2xl mx-auto my-10" style="width:calc(100% - 2rem)">

        <h2 class="ch-title mb-6">Edit Product</h2>

        @if ($errors->any())
            <div class="ch-alert-box ch-alert-error">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form action="{{ route('products.update', $product->id) }}"
              method="POST" enctype="multipart/form-data">

            @csrf
            @method('PUT')

            <label class="ch-label">Product Name</label>
            <input type="text" name="name"
                   value="{{ old('name', $product->name) }}"
                   class="ch-input" required>

            <label class="ch-label">Category</label>
            <select name="category_id"
                    class="ch-input" required>

                @foreach ($categories as $category)
                    <option value="{{ $category->id }}"
                        {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>

            <label class="ch-label">Description</label>
            <textarea name="description" rows="4"
                      class="ch-input" required>{{ old('description', $product->description) }}</textarea>

            <label class="ch-label">Price (₱)</label>
            <input type="number" name="price" step="0.01" min="0"
                   value="{{ old('price', $product->price) }}"
                   class="ch-input" required>

            <label class="ch-label">Current Image</label>

            @if ($product->image)
                <img src="{{ asset('storage/' . $product->image) }}"
                     class="ch-preview"
                     alt="Current product image">
            @else
                <p class="ch-muted mb-4">No image uploaded.</p>
            @endif

            <label class="ch-label">Replace Image (Optional)</label>
            <input type="file" name="image"
                   accept="image/jpeg,image/png,image/webp"
                   class="ch-input">

            <button type="submit"
                    class="ch-button ch-button-block">
                Save Changes
            </button>

        </form>

    </div>

</body>
</html>
