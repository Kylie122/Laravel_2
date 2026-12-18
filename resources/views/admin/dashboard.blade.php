<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - CampusHub</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="{{ asset('css/campushub.css') }}">
    
</head>

<body class="ch-shell min-h-screen">

    <nav class="ch-nav">
        <h1 class="ch-brand">CampusHub Admin</h1>
        <div class="ch-nav-actions">
            <span class="ch-nav-text">Administrator: {{ Auth::user()->name }}</span>

            <a href="/" class="ch-button ch-button-light ch-button-sm">Homepage</a>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button class="ch-button ch-button-outline-light ch-button-sm">Logout</button>
            </form>
        </div>
    </nav>

    <main class="max-w-6xl mx-auto p-8">

        <h2 class="ch-title mb-2">
            Admin Dashboard
        </h2>

        <p class="ch-muted mb-8">
            Welcome to the CampusHub administration panel.
        </p>

        <!-- Statistics -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">

            <div class="ch-panel p-6">
                <p class="ch-stat-label">Total Users</p>
                <h2 class="ch-stat-value mt-2">
                    {{ $totalUsers }}
                </h2>
            </div>

            <div class="ch-panel p-6">
                <p class="ch-stat-label">Administrators</p>
                <h2 class="ch-stat-value mt-2">
                    {{ $totalAdmins }}
                </h2>
            </div>

            <div class="ch-panel p-6">
                <p class="ch-stat-label">Standard Users</p>
                <h2 class="ch-stat-value mt-2">
                    {{ $totalStudents }}
                </h2>
            </div>

        </div>

        <!-- Management Cards -->
        <h2 class="ch-section-title text-xl mb-4">
            Management
        </h2>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

            <a href="{{ route('admin.users') }}"
               class="ch-panel ch-management-card p-6">

                <h3 class="ch-card-title text-xl">
                    Manage Users
                </h3>

                <p class="ch-muted mt-2">
                    View and manage registered student accounts.
                </p>

                <span class="ch-inline-link mt-4 inline-block">
                    View Users →
                </span>
            </a>

            <a href="{{ route('admin.products') }}"
               class="ch-panel ch-management-card p-6">

                <h3 class="ch-card-title text-xl">
                    Manage Products
                </h3>

                <p class="ch-muted mt-2">
                    View and manage all marketplace listings.
                </p>

                <span class="ch-inline-link mt-4 inline-block">
                    View Products →
                </span>
            </a>

            
            <a href="{{ route('admin.reports') }}"
            class="ch-panel ch-management-card p-6">

                <h3 class="ch-card-title text-xl">
                    Reports
                </h3>

                <p class="ch-muted mt-2">
                    Review reported marketplace listings and suspicious activity.
                </p>

                {{-- Pending Reports Count --}}
                <p class="ch-alert text-2xl font-bold mt-3">
                    {{ $totalPendingReports }} Pending Reports
                </p>

                <span class="ch-inline-link mt-4 inline-block">
                    View Reports →
                </span>

            </a>


        </div>

    </main>

</body>
</html>
