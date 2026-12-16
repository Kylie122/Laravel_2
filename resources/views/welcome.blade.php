
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CampusHub - Student Marketplace</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen">

    <nav class="bg-blue-700 text-white px-8 py-4 flex justify-between items-center">
        <a href="/" class="text-2xl font-bold">CampusHub</a>

        <div class="flex items-center gap-4">
            @auth
                <span>Welcome, {{ Auth::user()->name }}</span>
                @if (Auth::user()->role === 'admin')
                    <a href="{{ route('admin.dashboard') }}"
                    class="bg-yellow-400 text-blue-900 px-4 py-2 rounded font-semibold">
                    Admin Dashboard
                    </a>
                @endif
                <a href="{{ route('products.create') }}"
                   class="bg-yellow-400 text-blue-900 px-4 py-2 rounded font-semibold">
                    + Post Product
                </a>

                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button class="bg-white text-blue-700 px-4 py-2 rounded font-semibold">
                        Logout
                    </button>
                </form>
            @else
                <a href="{{ route('login') }}">Login</a>
                <a href="{{ route('register') }}"
                   class="bg-white text-blue-700 px-4 py-2 rounded font-semibold">
                    Register
                </a>
            @endauth
        </div>
    </nav>

    
    <section class="text-center py-16 px-4">
        <h2 class="text-4xl font-bold text-gray-800">
            Buy and Sell Within Your Campus
        </h2>

        <p class="text-gray-600 mt-4">
            Find affordable secondhand products from fellow students.
        </p>

        <form action="{{ route('home') }}" method="GET"
            class="max-w-2xl mx-auto mt-8 flex flex-col sm:flex-row gap-3">

            <input
                type="text"
                name="search"
                value="{{ request('search') }}"
                placeholder="Search for products..."
                class="flex-1 p-3 border rounded-lg shadow-sm"
            >

            <select name="category"
                    class="p-3 border rounded-lg shadow-sm">

                <option value="">All Categories</option>

                @foreach ($categories as $category)
                    <option value="{{ $category->id }}"
                        {{ request('category') == $category->id ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                @endforeach

            </select>

            <button type="submit"
                    class="bg-blue-700 text-white px-6 py-3 rounded-lg hover:bg-blue-800">
                Search
            </button>

        </form>
    </section>


    <section class="max-w-6xl mx-auto px-6 pb-16">

        @if (session('success'))
            <div class="bg-green-100 text-green-700 p-3 rounded mb-6">
                {{ session('success') }}
            </div>
        @endif

        <h3 class="text-2xl font-bold text-gray-800 mb-6">
            Latest Products
        </h3>

        @if ($products->count() > 0)
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">

                @foreach ($products as $product)
                    <div class="bg-white rounded-lg shadow overflow-hidden">

                        @if ($product->image)
                            <img src="{{ asset('storage/' . $product->image) }}"
                                 class="w-full h-48 object-cover"
                                 alt="{{ $product->name }}">
                        @else
                            <div class="w-full h-48 bg-gray-200 flex items-center justify-center text-gray-500">
                                No Image
                            </div>
                        @endif

                        <div class="p-5">
                            <h4 class="text-xl font-bold">
                                {{ $product->name }}
                            </h4>

                            <p class="text-blue-700 font-bold text-lg mt-2">
                                ₱{{ number_format($product->price, 2) }}
                            </p>

                            <p class="text-gray-500 mt-2">
                                {{ $product->category->name }}
                            </p>

                            <p class="text-sm text-gray-500 mt-2">
                                Seller: {{ $product->user->name }}
                            </p>

                            <p class="text-gray-600 mt-3">
                                {{ $product->description }}
                            </p>
                                 
                            @if (Auth::check() && Auth::id() === $product->user_id)

                                <div class="flex gap-3 mt-5">

                                    <a href="{{ route('products.edit', $product->id) }}"
                                    class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                                        Edit
                                    </a>

                                    <form action="{{ route('products.destroy', $product->id) }}"
                                        method="POST"
                                        onsubmit="return confirm('Are you sure you want to delete this product?')">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="bg-red-600 text-white px-4 py-2 rounded hover:bg-red-700">
                                            Delete
                                        </button>

                                    </form>

                                    @if ($product->status === 'available')
                                        <form action="{{ route('products.sold', $product->id) }}" method="POST">
                                            @csrf
                                            @method('PATCH')

                                            <button type="submit"
                                                    class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">
                                                Mark as Sold
                                            </button>
                                        </form>
                                    @endif


                                </div>

                            
                            @endif

                            {{-- Report Listing --}}
                            @auth
                                @if (Auth::id() !== $product->user_id)

                                    <div class="mt-5 border-t pt-4">

                                        <button
                                            type="button"
                                            onclick="document.getElementById('report-{{ $product->id }}').classList.toggle('hidden')"
                                            class="text-red-600 font-semibold hover:text-red-800">
                                            Report Listing
                                        </button>

                                        <form id="report-{{ $product->id }}"
                                              action="{{ route('products.report', $product->id) }}"
                                              method="POST"
                                              class="hidden mt-3 space-y-3">

                                            @csrf

                                            <select name="reason" required
                                                    class="w-full border rounded p-2">
                                                <option value="">Select a reason</option>
                                                <option value="Fake Listing">Fake Listing</option>
                                                <option value="Scam">Scam</option>
                                                <option value="Inappropriate Content">Inappropriate Content</option>
                                                <option value="Prohibited Item">Prohibited Item</option>
                                                <option value="Other">Other</option>
                                            </select>

                                            <textarea name="details"
                                                      maxlength="1000"
                                                      placeholder="Additional details (optional)"
                                                      class="w-full border rounded p-2"></textarea>

                                            <button type="submit"
                                                    class="bg-red-600 text-white px-4 py-2 rounded hover:bg-red-700">
                                                Submit Report
                                            </button>

                                        </form>

                                    </div>

                                @endif
                            @endauth

                        </div>
                    </div>

                @endforeach

            </div>
        @else
            <div class="bg-white rounded-lg shadow p-10 text-center">
                <h4 class="text-xl font-semibold text-gray-700">
                    No products available yet.
                </h4>

                <p class="text-gray-500 mt-2">
                    Be the first to post a product on CampusHub!
                </p>
            </div>
        @endif

    </section>

</body>
</html>
