<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CampusHub - Student Marketplace</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="{{ asset('css/campushub.css') }}">
    
   
</head>
<body class="ch-shell">

    <!-- NAVIGATION -->
    <nav class="ch-nav">
        <a href="/" class="ch-brand">CampusHub</a>

        <div class="ch-nav-actions">
            @auth
                <span class="ch-nav-text">Welcome, {{ Auth::user()->name }}</span>

                @if (Auth::user()->role === 'admin')
                    <a href="{{ route('admin.dashboard') }}" class="ch-button ch-button-outline-light ch-button-sm">
                        Admin Dashboard
                    </a>
                @endif

                <a href="{{ route('products.create') }}" class="ch-button ch-button-light ch-button-sm">
                    + Post Product
                </a>

                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button class="ch-button ch-button-outline-light ch-button-sm">Logout</button>
                </form>
            @else
                <a href="{{ route('login') }}" class="ch-nav-link">Login</a>
                <a href="{{ route('register') }}" class="ch-button ch-button-light ch-button-sm">Register</a>
            @endauth
        </div>
    </nav>

    <!-- HERO + SEARCH -->
    <header class="ch-hero">
        <div class="ch-container">
            <h1>Buy and sell on campus</h1>
            <p>Find secondhand items from students in your community, or post something you no longer need.</p>

            <form action="{{ route('home') }}" method="GET" class="ch-search">
                <input type="text" name="search" value="{{ request('search') }}"
                       placeholder="Search products..." class="ch-input">

                <select name="category" class="ch-input ch-select">
                    <option value="">All categories</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}"
                            {{ (string) request('category') === (string) $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>

                <button type="submit" class="ch-button ch-button-light">Search</button>
            </form>
        </div>
    </header>

    <main class="ch-container">

        @if (session('success'))
            <div class="ch-alert-box ch-alert-success">{{ session('success') }}</div>
        @endif

        @if (session('error'))
            <div class="ch-alert-box ch-alert-error">{{ session('error') }}</div>
        @endif

        @if ($errors->any())
            <div class="ch-alert-box ch-alert-error">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <!-- CATEGORY CHIPS -->
        <div class="ch-chips">
            <a href="{{ route('home', array_filter(['search' => request('search')])) }}"
               class="ch-chip {{ request('category') ? '' : 'ch-chip-active' }}">All</a>

            @foreach ($categories as $category)
                <a href="{{ route('home', array_filter(['search' => request('search'), 'category' => $category->id])) }}"
                   class="ch-chip {{ (string) request('category') === (string) $category->id ? 'ch-chip-active' : '' }}">
                    {{ $category->name }}
                </a>
            @endforeach
        </div>

        <!-- PRODUCT LISTINGS -->
        @if ($products->isEmpty())
            <div class="ch-panel ch-empty">
                <h2 class="ch-section-title">No products found</h2>
                <p>Try a different search or category, or post the first listing.</p>
            </div>
        @else
            <div class="ch-grid">
                @foreach ($products as $product)
                    <article class="ch-panel ch-product-card">

                        @if ($product->image)
                            <img src="{{ asset('storage/' . $product->image) }}"
                                 alt="{{ $product->name }}" class="ch-product-image">
                        @else
                            <div class="ch-product-placeholder">No image available</div>
                        @endif

                        <div class="ch-product-body">
                            <span class="ch-badge" style="align-self:flex-start">
                                {{ $product->category->name ?? 'Uncategorized' }}
                            </span>

                            <h3 class="ch-product-name">{{ $product->name }}</h3>
                            <p class="ch-product-desc">{{ $product->description }}</p>

                            <p class="ch-price">₱{{ number_format($product->price, 2) }}</p>
                            <p class="ch-meta">Seller: {{ $product->user->name ?? 'Unknown' }}</p>

                            @auth
                                <div class="ch-card-actions">
                                    @if ($product->user_id === Auth::id())
                                        <a href="{{ route('products.edit', $product->id) }}"
                                           class="ch-button ch-button-dark ch-button-sm">Edit</a>

                                        <form action="{{ route('products.sold', $product->id) }}" method="POST">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="ch-button ch-button-muted ch-button-sm">
                                                Mark as sold
                                            </button>
                                        </form>

                                        <form action="{{ route('products.destroy', $product->id) }}" method="POST"
                                              onsubmit="return confirm('Are you sure you want to delete this product?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="ch-button ch-button-danger ch-button-sm">
                                                Delete
                                            </button>
                                        </form>
                                    @else
                                        <details class="ch-report">
                                            <summary>Report this listing</summary>

                                            <form action="{{ route('products.report', $product->id) }}" method="POST">
                                                @csrf

                                                <select name="reason" class="ch-input" required>
                                                    <option value="">Select a reason</option>
                                                    @foreach (['Fake Listing', 'Scam', 'Inappropriate Content', 'Prohibited Item', 'Other'] as $reason)
                                                        <option value="{{ $reason }}">{{ $reason }}</option>
                                                    @endforeach
                                                </select>

                                                <textarea name="details" rows="2" maxlength="1000"
                                                          placeholder="Details (optional)" class="ch-input"></textarea>

                                                <button type="submit" class="ch-button ch-button-danger ch-button-sm">
                                                    Submit report
                                                </button>
                                            </form>
                                        </details>
                                    @endif
                                </div>
                            @endauth
                        </div>
                    </article>
                @endforeach
            </div>
        @endif
    </main>

</body>
</html>
