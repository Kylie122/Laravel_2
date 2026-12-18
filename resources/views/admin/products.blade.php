<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Products - CampusHub</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="{{ asset('css/campushub.css') }}">
    
</head>
<body class="ch-shell min-h-screen">

    <nav class="ch-nav">
        <h1 class="ch-brand">CampusHub Admin</h1>
        <a href="{{ route('admin.dashboard') }}" class="ch-button ch-button-light ch-button-sm">
            Back to Dashboard
        </a>
    </nav>

    <main class="max-w-7xl mx-auto p-8">

        <h2 class="ch-title mb-6">Manage Products</h2>

        @if (session('success'))
            <div class="ch-alert-box ch-alert-success">
                {{ session('success') }}
            </div>
        @endif

        <div class="ch-panel ch-table-wrap">
            <table class="ch-table w-full text-left">
                <thead>
                    <tr>
                        <th >ID</th>
                        <th >Product</th>
                        <th >Seller</th>
                        <th >Category</th>
                        <th >Price</th>
                        <th >Status</th>
                        <th >Action</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($products as $product)
                        <tr>
                            <td >{{ $product->id }}</td>

                            <td style="font-weight:700">
                                {{ $product->name }}
                            </td>

                            <td >
                                {{ $product->user->name ?? 'Deleted User' }}
                            </td>

                            <td >
                                {{ $product->category->name ?? 'Uncategorized' }}
                            </td>

                            <td >
                                ₱{{ number_format($product->price, 2) }}
                            </td>

                            <td >
                                <span class="ch-badge {{ $product->status === 'available' ? 'ch-badge-success' : 'ch-badge-neutral' }}">{{ ucfirst($product->status) }}</span>
                            </td>

                            <td >
                                <form action="{{ route('admin.products.delete', $product->id) }}"
                                      method="POST"
                                      onsubmit="return confirm('Are you sure you want to delete this product?')">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="ch-button ch-button-danger ch-button-sm">
                                        Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="ch-table-empty">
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
