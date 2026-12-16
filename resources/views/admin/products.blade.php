
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Products - CampusHub</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen">

    <nav class="bg-blue-900 text-white px-8 py-4 flex justify-between items-center">
        <h1 class="text-2xl font-bold">CampusHub Admin</h1>

        <a href="{{ route('admin.dashboard') }}"
           class="bg-white text-blue-900 px-4 py-2 rounded">
            Back to Dashboard
        </a>
    </nav>

    <main class="max-w-7xl mx-auto p-8">

        <h2 class="text-3xl font-bold mb-6">Manage Products</h2>

        @if (session('success'))
            <div class="bg-green-100 text-green-700 p-3 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif

        <div class="bg-white rounded-lg shadow overflow-x-auto">
            <table class="w-full text-left">
                <thead class="bg-gray-200">
                    <tr>
                        <th class="p-4">ID</th>
                        <th class="p-4">Product</th>
                        <th class="p-4">Seller</th>
                        <th class="p-4">Category</th>
                        <th class="p-4">Price</th>
                        <th class="p-4">Status</th>
                        <th class="p-4">Action</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($products as $product)
                        <tr class="border-t">
                            <td class="p-4">{{ $product->id }}</td>

                            <td class="p-4 font-semibold">
                                {{ $product->name }}
                            </td>

                            <td class="p-4">
                                {{ $product->user->name ?? 'Deleted User' }}
                            </td>

                            <td class="p-4">
                                {{ $product->category->name ?? 'Uncategorized' }}
                            </td>

                            <td class="p-4">
                                ₱{{ number_format($product->price, 2) }}
                            </td>

                            <td class="p-4">
                                {{ ucfirst($product->status) }}
                            </td>

                            <td class="p-4">
                                <form action="{{ route('admin.products.delete', $product->id) }}"
                                      method="POST"
                                      onsubmit="return confirm('Are you sure you want to delete this product?')">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="bg-red-600 text-white px-3 py-2 rounded">
                                        Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="p-6 text-center text-gray-500">
                                No products found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </main>

</body>
</html>
