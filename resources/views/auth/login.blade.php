
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | CampusHub</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center">

    <div class="bg-white p-8 rounded-xl shadow-md w-full max-w-md">
        <h1 class="text-3xl font-bold text-center text-blue-700 mb-2">
            CampusHub
        </h1>

        <p class="text-center text-gray-500 mb-6">
            Login to your account
        </p>

         @if (session('login_error'))
                <div class="bg-red-100 text-red-700 p-3 rounded mb-4">
                    {{ session('login_error') }}
                </div>
        @endif

         @if ($errors->any())
                <div class="bg-red-100 text-red-700 p-3 rounded mb-4">
                    @foreach ($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
         @endif

        <form action="{{ route('login') }}" method="POST">
            @csrf

            <label class="block mb-1">Email Address</label>
            <input type="email" name="email" value="{{ old('email') }}"
                class="w-full border p-3 rounded mb-4" required>

            <label class="block mb-1">Password</label>
            <input type="password" name="password"
                class="w-full border p-3 rounded mb-5" required>

            <button type="submit"
                class="w-full bg-blue-600 text-white p-3 rounded hover:bg-blue-700">
                Login
            </button>
        </form>

        <p class="text-center mt-5 text-gray-600">
            Don't have an account?
            <a href="{{ route('register') }}" class="text-blue-600 font-semibold">
                Register
            </a>
        </p>
    </div>

</body>
</html>
