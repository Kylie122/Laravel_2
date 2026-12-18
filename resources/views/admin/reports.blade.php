<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reports - CampusHub Admin</title>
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

    <main class="max-w-7xl mx-auto p-8">

        <h2 class="ch-title mb-6">Reported Products</h2>

        @if (session('success'))
            <div class="ch-alert-box ch-alert-success">
                {{ session('success') }}
            </div>
        @endif

        <div class="ch-panel ch-table-wrap">

            <table class="ch-table w-full text-left">
                <thead>
                    <tr>
                        <th >ID</th>
                        <th >Reported By</th>
                        <th >Product</th>
                        <th >Reason</th>
                        <th >Details</th>
                        <th >Status</th>
                        <th >Actions</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($reports as $report)
                        <tr>

                            <td >{{ $report->id }}</td>

                            <td >
                                {{ $report->user->name ?? 'Deleted User' }}
                            </td>

                            <td >
                                {{ $report->product->name ?? 'Deleted Product' }}
                            </td>

                            <td >{{ $report->reason }}</td>

                            <td >
                                {{ $report->details ?? 'No additional details' }}
                            </td>

                            <td >
                                <span class="ch-badge {{ $report->status === 'pending' ? 'ch-badge-pending' : ($report->status === 'reviewed' ? 'ch-badge-success' : 'ch-badge-neutral') }}">
                                    {{ ucfirst($report->status) }}
                                </span>
                            </td>

                            <td >
                                <div class="flex gap-2 flex-wrap">

                                    @if ($report->status === 'pending')
                                        <form action="{{ route('admin.reports.status', $report->id) }}" method="POST">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="status" value="reviewed">

                                            <button type="submit"
                                                class="ch-button ch-button-success ch-button-sm">
                                                Review
                                            </button>
                                        </form>

                                        <form action="{{ route('admin.reports.status', $report->id) }}" method="POST">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="status" value="dismissed">

                                            <button type="submit"
                                                class="ch-button ch-button-muted ch-button-sm">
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
                                                class="ch-button ch-button-danger ch-button-sm">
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
                                            class="ch-button ch-button-danger ch-button-sm">
                                            Delete Report
                                        </button>
                                    </form>

                                </div>
                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="ch-table-empty">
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
