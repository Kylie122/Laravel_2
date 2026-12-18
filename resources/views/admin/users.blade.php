<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Management - CampusHub</title>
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

    <main class="max-w-6xl mx-auto p-8">

        <h2 class="ch-title mb-6">User Management</h2>

        @if (session('success'))
            <div class="ch-alert-box ch-alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="ch-alert-box ch-alert-error">
                {{ session('error') }}
            </div>
        @endif

        <div class="ch-panel ch-table-wrap">

            <table class="ch-table w-full text-left">
                <thead>
                    <tr>
                        <th >ID</th>
                        <th >Name</th>
                        <th >Email</th>
                        <th >Role</th>
                        <th >Action</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($users as $user)
                        <tr>
                            <td >{{ $user->id }}</td>
                            <td >{{ $user->name }}</td>
                            <td >{{ $user->email }}</td>
                            <td >
                                <span class="ch-badge">
                                    {{ ucfirst($user->role) }}
                                </span>
                            </td>
                            <td >
                                @if ($user->id !== Auth::id())
                                    <form action="{{ route('admin.users.delete', $user->id) }}"
                                          method="POST"
                                          onsubmit="return confirm('Are you sure you want to delete this account?')">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="ch-button ch-button-danger ch-button-sm">
                                            Delete
                                        </button>
                                    </form>
                                @else
                                    <span class="ch-muted">Current account</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="ch-table-empty">
                                No users found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>

        </div>

    </main>

</body>
</html>
