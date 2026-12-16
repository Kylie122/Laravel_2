
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register | CampusHub</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center">

    <div class="bg-white p-8 rounded-xl shadow-md w-full max-w-md">
        <h1 class="text-3xl font-bold text-center text-blue-700 mb-2">
            CampusHub
        </h1>

        <p class="text-center text-gray-500 mb-6">
            Create your student account
        </p>

        @if ($errors->any())
            <div class="bg-red-100 text-red-700 p-3 rounded mb-4">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form action="{{ route('register') }}" method="POST">
            @csrf

            <label class="block mb-1">Full Name</label>
            <input type="text" name="name" value="{{ old('name') }}"
                class="w-full border p-3 rounded mb-4" required>

            <label class="block mb-1">Email Address</label>
            <input type="email" name="email" value="{{ old('email') }}"
                class="w-full border p-3 rounded mb-4" required>

            <label class="block mb-1">Password</label>
            <input type="password" name="password"
                class="w-full border p-3 rounded mb-4" required>

            <label class="block mb-1">Confirm Password</label>
            <input type="password" name="password_confirmation"
                class="w-full border p-3 rounded mb-5" required>

            <button type="submit"
                class="w-full bg-blue-600 text-white p-3 rounded hover:bg-blue-700">
                Create Account
            </button>
        </form>

        <p class="text-center mt-5 text-gray-600">
            Already have an account?
            <a href="{{ route('login') }}" class="text-blue-600 font-semibold">
                Login
            </a>
        </p>
    </div>

</body>
</html>
