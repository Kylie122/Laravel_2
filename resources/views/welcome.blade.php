<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CampusHub - Student Marketplace</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Manrope:wght@500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --navy: #17243a;
            --navy-light: #263d59;
            --cream: #f7f5ef;
            --orange: #f5a34b;
            --orange-dark: #d87929;
        }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            background: var(--cream);
            color: var(--navy);
            font-family: 'DM Sans', sans-serif;
        }
        .heading-font { font-family: 'Manrope', sans-serif; }
        .hero-bg {
            background:
                radial-gradient(circle at 85% 20%, rgba(245,163,75,.18), transparent 28%),
                linear-gradient(120deg, var(--navy), var(--navy-light));
        }
        .brand-accent { color: var(--orange); }
        .accent-button {
            background: var(--orange);
            color: var(--navy);
            transition: background .18s ease, transform .18s ease;
        }
        .accent-button:hover { background: #ffc078; transform: translateY(-1px); }
        .product-card {
            border: 1px solid #ece8de;
            box-shadow: 0 5px 18px rgba(23,36,58,.035);
            transition: transform .2s ease, box-shadow .2s ease;
        }
        .product-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 16px 32px rgba(23,36,58,.09);
        }
        .product-image { height: 220px; width: 100%; object-fit: cover; }
        .category-chip { transition: all .18s ease; }
        .category-chip:hover { border-color: var(--navy); color: var(--navy); }
        .soft-focus:focus { outline: 3px solid rgba(245,163,75,.35); outline-offset: 2px; }
        @media (max-width: 640px) {
            .product-image { height: 185px; }
        }
    </style>
</head>
<body class="min-h-screen flex flex-col">

    <!-- NAVIGATION -->
    <nav class="sticky top-0 z-40 bg-[#17243a] text-white shadow-lg">
        <div class="mx-auto flex max-w-7xl items-center justify-between gap-4 px-5 py-4 sm:px-6">
            <a href="/" class="heading-font text-2xl font-extrabold tracking-tight">
                Campus<span class="brand-accent">Hub</span>
            </a>

            <div class="flex items-center gap-3 sm:gap-5">
                @auth
                    <span class="text-xs text-slate-300 sm:text-sm">
                        Welcome, {{ Auth::user()->name }}
                    </span>
                    @if (Auth::user()->role === 'admin')
                        <a href="{{ route('admin.dashboard') }}"
                           class="rounded-lg border border-white/20 px-2 py-2 text-xs font-semibold transition hover:bg-white/10 sm:px-3 sm:text-sm">
                            Admin Dashboard
                        </a>
                    @endif
                    <a href="{{ route('products.create') }}"
                       class="accent-button rounded-lg px-3 py-2 text-sm font-bold sm:px-4">
                        + Post Product
                    </a>

                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button class="rounded-lg bg-white px-3 py-2 text-sm font-bold text-[#17243a] transition hover:bg-slate-100">
                            Logout
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="text-sm font-semibold text-slate-200 transition hover:text-orange-300">Login</a>
                    <a href="{{ route('register') }}"
                       class="accent-button rounded-lg px-4 py-2 text-sm font-bold">
                        Register
                    </a>
                @endauth
            </div>
        </div>
