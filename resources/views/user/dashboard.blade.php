<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Dashboard - Procurement System</title>
    <link rel="stylesheet" href="{{ asset('css/user-styles.css') }}">
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50">
    <!-- Header -->
    <header class="bg-white shadow-sm border-b">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center py-4">
                <h1 class="text-2xl font-bold text-gray-900">Procurement System</h1>
                <div class="flex items-center gap-4">
                    <span class="text-gray-700">{{ Auth::user()->name }}</span>
                    <form action="{{ route('logout') }}" method="POST" class="inline">
                        @csrf
                        <button type="submit" class="text-red-600 hover:text-red-700">Logout</button>
                    </form>
                </div>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="mb-6">
            <h2 class="text-3xl font-bold text-gray-900 mb-2">Dashboard</h2>
            <a href="{{ route('user.create-pr') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg font-medium inline-block">
                + Create New PR
            </a>
        </div>

        <!-- Filter Tabs -->
        <div class="mb-6 flex gap-2 border-b">
            <a href="{{ route('user.dashboard', ['filter' => 'all']) }}" 
               class="filter-tab px-6 py-3 font-medium {{ $filter === 'all' ? 'active text-blue-600 border-b-2 border-blue-600' : 'text-gray-600 hover:text-gray-900' }}" 
               data-filter="all">
                All
            </a>
            <a href="{{ route('user.dashboard', ['filter' => 'ongoing']) }}" 
               class="filter-tab px-6 py-3 font-medium {{ $filter === 'ongoing' ? 'active text-blue-600 border-b-2 border-blue-600' : 'text-gray-600 hover:text-gray-900' }}" 
               data-filter="ongoing">
                Ongoing
            </a>
            <a href="{{ route('user.dashboard', ['filter' => 'completed']) }}" 
               class="filter-tab px-6 py-3 font-medium {{ $filter === 'completed' ? 'active text-blue-600 border-b-2 border-blue-600' : 'text-gray-600 hover:text-gray-900' }}" 
               data-filter="completed">
                Completed
            </a>
        </div>

        <!-- PR Cards -->
        <div id="prList" class="space-y-4">
            @forelse($prs as $pr)
                @php
                    $status = $pr->isReceived() ? 'received' : ($pr->isCompleted() ? 'completed' : 'ongoing');
                @endphp
                <div class="pr-card bg-white rounded-lg shadow-md p-6 border-l-4 {{ $status === 'completed' || $status === 'received' ? 'border-green-500' : 'border-orange-500' }}" data-status="{{ $status }}">
                    <div class="flex justify-between items-start mb-4">
                        <div>
                            <h3 class="text-xl font-semibold text-gray-900">PR #{{ str_pad($pr->id, 3, '0', STR_PAD_LEFT) }}</h3>
                            <p class="text-sm text-gray-500 mt-1">{{ ucfirst(str_replace('_', ' ', $pr->type)) }} | {{ $pr->department->department_name ?? 'N/A' }}</p>
                        </div>
                        <span class="status-badge {{ $status === 'completed' || $status === 'received' ? 'bg-green-100 text-green-800' : 'bg-orange-100 text-orange-800' }} px-3 py-1 rounded-full text-sm font-medium">
                            {{ ucfirst($status) }}
                        </span>
                    </div>
                    <p class="text-gray-700 mb-4">{{ Str::limit($pr->description, 100) }}...</p>
                    <div class="flex justify-between items-center">
                        <span class="text-sm text-gray-500">Created: {{ $pr->created_at->format('F d, Y') }}</span>
                        <div class="flex gap-2">
                            <a href="{{ route('user.pr-details', $pr->id) }}" class="view-details-btn text-blue-600 hover:text-blue-700 font-medium">
                                View Details →
                            </a>
                            @if($status === 'completed' && !$pr->isReceived())
                                <form action="{{ route('user.mark-received', $pr->id) }}" method="POST" class="inline">
                                    @csrf
                                    <button type="submit" class="received-btn bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg font-medium">
                                        Received
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>
                </div>
            @empty
                <div class="pr-card bg-white rounded-lg shadow-md p-8 text-center">
                    <p class="text-gray-500 mb-4">No procurement requests found.</p>
                    <a href="{{ route('user.create-pr') }}" class="text-blue-600 hover:text-blue-700 inline-block">
                        Create your first PR
                    </a>
                </div>
            @endforelse
        </div>
    </main>

    <script src="{{ asset('js/user-script.js') }}"></script>
</body>
</html>
