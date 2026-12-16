    <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reports - CampusHub Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 min-h-screen">

    <nav class="bg-blue-900 text-white px-8 py-4 flex justify-between items-center">
        <h1 class="text-2xl font-bold">CampusHub Admin</h1>

        <a href="{{ route('admin.dashboard') }}"
           class="bg-white text-blue-900 px-4 py-2 rounded">
            Back to Dashboard
        </a>
    </nav>

    <main class="max-w-7xl mx-auto p-8">

        <h2 class="text-3xl font-bold mb-6">Reported Products</h2>

        @if (session('success'))
            <div class="bg-green-100 text-green-700 p-3 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif

        <div class="bg-white rounded-lg shadow overflow-x-auto">

            <table class="w-full text-left">
                <thead class="bg-gray-200">
                    <tr>
                        <th class="p-4">ID</th>
                        <th class="p-4">Reported By</th>
                        <th class="p-4">Product</th>
                        <th class="p-4">Reason</th>
                        <th class="p-4">Details</th>
                        <th class="p-4">Status</th>
                        <th class="p-4">Actions</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($reports as $report)
                        <tr class="border-t">

                            <td class="p-4">{{ $report->id }}</td>

                            <td class="p-4">
                                {{ $report->user->name ?? 'Deleted User' }}
                            </td>

                            <td class="p-4">
                                {{ $report->product->name ?? 'Deleted Product' }}
                            </td>

                            <td class="p-4">{{ $report->reason }}</td>

                            <td class="p-4">
                                {{ $report->details ?? 'No additional details' }}
                            </td>

                            <td class="p-4">
                                <span class="px-3 py-1 rounded
                                    {{ $report->status === 'pending' ? 'bg-yellow-100 text-yellow-700' : 'bg-gray-100 text-gray-700' }}">
                                    {{ ucfirst($report->status) }}
                                </span>
                            </td>

                            <td class="p-4">
                                <div class="flex gap-2 flex-wrap">

                                    @if ($report->status === 'pending')
                                        <form action="{{ route('admin.reports.status', $report->id) }}" method="POST">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="status" value="reviewed">

                                            <button type="submit"
                                                class="bg-green-600 text-white px-3 py-1 rounded">
                                                Review
                                            </button>
                                        </form>

                                        <form action="{{ route('admin.reports.status', $report->id) }}" method="POST">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="status" value="dismissed">

                                            <button type="submit"
                                                class="bg-gray-600 text-white px-3 py-1 rounded">
                                                Dismiss
                                            </button>
                                        </form>
                                    @endif
                                    @if ($report->product)
                                        <form action="{{ route('admin.products.delete', $report->product->id) }}"
                                            method="POST"
                                            onsubmit="return confirm('Are you sure you want to delete this product listing?');">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                class="bg-red-800 text-white px-3 py-1 rounded hover:bg-red-900">
                                                Delete Product
                                            </button>
                                        </form>
                                    @endif
                                    <form action="{{ route('admin.reports.delete', $report->id) }}"
                                          method="POST"
                                          onsubmit="return confirm('Are you sure you want to delete this report?');">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                            class="bg-red-600 text-white px-3 py-1 rounded hover:bg-red-700">
                                            Delete Report
                                        </button>
                                    </form>

                                </div>
                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="p-6 text-center text-gray-500">
                                No reports submitted yet.
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>

        </div>

    </main>

</body>
</html>
