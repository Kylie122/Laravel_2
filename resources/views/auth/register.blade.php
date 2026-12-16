<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register | CampusHub</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="{{ asset('css/campushub.css') }}">
</head>

<body class="ch-shell min-h-screen flex items-center justify-center px-4 py-8">

    <div class="ch-panel ch-auth-panel w-full max-w-md">

        <div class="text-center mb-8">
            <h1 class="ch-brand text-4xl">CampusHub</h1>
            <div class="ch-brand-rule w-12 h-1 rounded-full mx-auto mt-3 mb-4"></div>
            <h2 class="ch-title">Create your account</h2>
            <p class="ch-muted text-sm">Join CampusHub and start exploring the marketplace.</p>
        </div>

        @if ($errors->any())
            <div class="ch-alert-box ch-alert-error">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form action="{{ route('register') }}" method="POST">
            @csrf

            <div class="ch-field-group">
                <label for="name" class="ch-label">Full name</label>
                <input type="text" id="name" name="name"
                       value="{{ old('name') }}"
                       placeholder="Enter your full name" class="ch-input" required>
            </div>

            <div class="ch-field-group">
                <label for="email" class="ch-label">Email address</label>
                <input type="email" id="email" name="email"
                       value="{{ old('email') }}"
                       placeholder="Enter your email address" class="ch-input" required>
            </div>

            <div class="ch-field-group">
                <label for="password" class="ch-label">Password</label>
                <input type="password" id="password" name="password"
                       placeholder="Create a password" class="ch-input" required>
            </div>

            <div class="ch-field-group">
                <label for="password_confirmation" class="ch-label">Confirm password</label>
                <input type="password" id="password_confirmation" name="password_confirmation"
                       placeholder="Confirm your password" class="ch-input" required>
            </div>

            <button type="submit" class="ch-button ch-button-block">Create account</button>
        </form>

        <div class="mt-7 pt-6 text-center" style="border-top:1px solid var(--ch-border)">
            <p class="text-sm ch-muted">
                Already have an account?
                <a href="{{ route('login') }}" class="ch-inline-link">Login</a>
            </p>
        </div>

        <p class="text-center text-xs ch-muted mt-6">
            © {{ date('Y') }} CampusHub. All rights reserved.
        </p>

    </div>

</body>
</html>
