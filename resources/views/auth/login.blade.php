
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | CampusHub</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="{{ asset('css/campushub.css') }}">
</head>

<body class="bg-gray-100 min-h-screen flex items-center justify-center px-4 py-8">

    <div class="bg-white p-8 sm:p-10 rounded-2xl shadow-lg border border-gray-200 w-full max-w-md">

        <!-- Logo / Heading -->
        <div class="text-center mb-8">

            <h1 class="text-4xl font-extrabold text-blue-700 tracking-tight">
                CampusHub
            </h1>

            <div class="w-12 h-1 bg-blue-600 rounded-full mx-auto mt-3 mb-4"></div>

            <h2 class="text-xl font-bold text-gray-800">
                Welcome Back!
            </h2>

            <p class="text-gray-500 text-sm mt-2">
                Login to access your CampusHub account.
            </p>

        </div>

        <!-- Login Error -->
        @if (session('login_error'))
            <div class="bg-red-100 border border-red-200 text-red-700 p-4 rounded-lg mb-5 text-sm">
                {{ session('login_error') }}
            </div>
        @endif

        <!-- Validation Errors -->
        @if ($errors->any())
            <div class="bg-red-100 border border-red-200 text-red-700 p-4 rounded-lg mb-5 text-sm">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <!-- Login Form -->
        <form action="{{ route('login') }}" method="POST">
            @csrf

            <!-- Email -->
            <div class="mb-5">
                <label for="email" class="block text-sm font-semibold text-gray-700 mb-2">
                    Email Address
                </label>

                <input
                    type="email"
                    id="email"
                    name="email"
                    value="{{ old('email') }}"
                    placeholder="Enter your email address"
                    class="w-full border border-gray-300 bg-gray-50 px-4 py-3 rounded-lg outline-none transition focus:bg-white focus:border-blue-600 focus:ring-2 focus:ring-blue-100"
                    required
                >
            </div>

            <!-- Password -->
            <div class="mb-6">
                <label for="password" class="block text-sm font-semibold text-gray-700 mb-2">
                    Password
                </label>

                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Enter your password"
                    class="w-full border border-gray-300 bg-gray-50 px-4 py-3 rounded-lg outline-none transition focus:bg-white focus:border-blue-600 focus:ring-2 focus:ring-blue-100"
                    required
                >
            </div>

            <!-- Login Button -->
            <button
                type="submit"
                class="w-full bg-blue-600 text-white font-bold py-3 rounded-lg shadow-md hover:bg-blue-700 hover:shadow-lg active:scale-[0.98] transition duration-200"
            >
                Login to Account
            </button>

        </form>

        <!-- Register Link -->
        <div class="mt-7 pt-6 border-t border-gray-200 text-center">

            <p class="text-sm text-gray-500">
                Don't have an account?

                <a href="{{ route('register') }}"
                   class="text-blue-600 font-bold hover:text-blue-800 hover:underline transition">
                    Create an Account
                </a>
            </p>

        </div>

        <!-- Footer -->
        <p class="text-center text-xs text-gray-400 mt-6">
            © {{ date('Y') }} CampusHub. All rights reserved.
        </p>

    </div>

</body>
</html>
