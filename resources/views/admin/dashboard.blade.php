
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - CampusHub</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 min-h-screen">

    <nav class="bg-blue-900 text-white px-8 py-4 flex justify-between items-center">
        <h1 class="text-2xl font-bold">CampusHub Admin</h1>

        <div class="flex gap-4 items-center">
            <span>Administrator: {{ Auth::user()->name }}</span>

            <a href="/" class="bg-white text-blue-900 px-4 py-2 rounded">
                Homepage
            </a>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button class="bg-red-500 px-4 py-2 rounded">
                    Logout
                </button>
            </form>
        </div>
    </nav>

    <main class="max-w-6xl mx-auto p-8">

        <h2 class="text-3xl font-bold text-gray-800 mb-2">
            Admin Dashboard
        </h2>

        <p class="text-gray-600 mb-8">
            Welcome to the CampusHub administration panel.
        </p>

        <!-- Statistics -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">

            <div class="bg-white p-6 rounded-lg shadow">
                <p class="text-gray-500">Total Users</p>
                <h2 class="text-3xl font-bold text-blue-900 mt-2">
                    {{ $totalUsers }}
                </h2>
            </div>

            <div class="bg-white p-6 rounded-lg shadow">
                <p class="text-gray-500">Administrators</p>
                <h2 class="text-3xl font-bold text-purple-700 mt-2">
                    {{ $totalAdmins }}
                </h2>
            </div>

            <div class="bg-white p-6 rounded-lg shadow">
                <p class="text-gray-500">Standard Users</p>
                <h2 class="text-3xl font-bold text-green-700 mt-2">
                    {{ $totalStudents }}
                </h2>
            </div>

        </div>

        <!-- Management Cards -->
        <h2 class="text-xl font-bold text-gray-800 mb-4">
            Management
        </h2>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

            <a href="{{ route('admin.users') }}"
               class="block bg-white p-6 rounded-lg shadow hover:shadow-lg transition">

                <h3 class="text-xl font-bold text-blue-900">
                    Manage Users
                </h3>

                <p class="text-gray-600 mt-2">
                    View and manage registered student accounts.
                </p>

                <span class="text-blue-700 font-semibold mt-4 inline-block">
                    View Users →
                </span>
            </a>

            <a href="{{ route('admin.products') }}"
               class="block bg-white p-6 rounded-lg shadow hover:shadow-lg transition">

                <h3 class="text-xl font-bold text-blue-900">
                    Manage Products
                </h3>

                <p class="text-gray-600 mt-2">
                    View and manage all marketplace listings.
                </p>

                <span class="text-blue-700 font-semibold mt-4 inline-block">
                    View Products →
                </span>
            </a>

            
            <a href="{{ route('admin.reports') }}"
            class="block bg-white p-6 rounded-lg shadow hover:shadow-lg transition">

                <h3 class="text-xl font-bold text-blue-900">
                    Reports
                </h3>

                <p class="text-gray-600 mt-2">
                    Review reported marketplace listings and suspicious activity.
                </p>

                {{-- Pending Reports Count --}}
                <p class="text-2xl font-bold text-red-600 mt-3">
                    {{ $totalPendingReports }} Pending Reports
                </p>

                <span class="text-blue-700 font-semibold mt-4 inline-block">
                    View Reports →
                </span>

            </a>


        </div>

    </main>

</body>
</html>
