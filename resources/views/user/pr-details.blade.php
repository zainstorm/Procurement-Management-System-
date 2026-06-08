<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PR Details - Procurement System</title>
    <link rel="stylesheet" href="{{ asset('css/user-styles.css') }}">
</head>
<body>
    <div class="container">
        <!-- Header -->
        <header class="header">
            <div class="header-content">
                <h1>Procurement System</h1>
                <div class="user-info">
                    <span>{{ Auth::user()->name }}</span>
                    <form action="{{ route('logout') }}" method="POST" class="inline">
                        @csrf
                        <button type="submit" class="btn-logout">Logout</button>
                    </form>
                </div>
            </div>
        </header>

        <!-- Main Content -->
        <main class="main-content">
            <div class="page-header">
                <a href="{{ route('user.dashboard') }}" class="btn-back">
                    ← Back to Dashboard
                </a>
                <h2>Procurement Request #{{ str_pad($pr->id, 3, '0', STR_PAD_LEFT) }}</h2>
            </div>

            @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                    {{ session('error') }}
                </div>
            @endif

            @php
                $status = $pr->isReceived() ? 'received' : ($pr->isCompleted() ? 'completed' : 'ongoing');
            @endphp

            <!-- Status Card -->
            <div class="status-card">
                <div class="status-item">
                    <span class="status-label">Status:</span>
                    <span class="status-badge {{ $status === 'completed' || $status === 'received' ? 'status-completed' : 'status-ongoing' }}">{{ ucfirst($status) }}</span>
                </div>
                <div class="status-item">
                    <span class="status-label">Created:</span>
                    <span class="status-value">{{ $pr->created_at->format('F d, Y') }}</span>
                </div>
                <div class="status-item">
                    <span class="status-label">Last Updated:</span>
                    <span class="status-value">{{ $pr->updated_at->format('F d, Y') }}</span>
                </div>
            </div>

            <!-- Details Card -->
            <div class="details-card">
                <h3>Details</h3>
                <div class="detail-row">
                    <span class="detail-label">Type:</span>
                    <span class="detail-value">{{ ucfirst(str_replace('_', ' ', $pr->type)) }}</span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Department:</span>
                    <span class="detail-value">{{ $pr->department->department_name ?? 'N/A' }}</span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Description:</span>
                    <p class="detail-value detail-description">
                        {{ $pr->description }}
                    </p>
                </div>
            </div>

            <!-- Progress Timeline -->
            <div class="timeline-card">
                <h3>Progress Timeline</h3>
                <div class="timeline">
                    <div class="timeline-item completed">
                        <div class="timeline-marker"></div>
                        <div class="timeline-content">
                            <span class="timeline-title">PR Created</span>
                            <span class="timeline-date">{{ $pr->created_at->format('F d, Y') }}</span>
                        </div>
                    </div>
                    @if($status === 'ongoing')
                        <div class="timeline-item active">
                            <div class="timeline-marker"></div>
                            <div class="timeline-content">
                                <span class="timeline-title">Processing</span>
                                <span class="timeline-date">In Progress...</span>
                            </div>
                        </div>
                    @endif
                    @if($status === 'completed' || $status === 'received')
                        <div class="timeline-item completed">
                            <div class="timeline-marker"></div>
                            <div class="timeline-content">
                                <span class="timeline-title">Completed</span>
                                <span class="timeline-date">{{ $pr->completed?->timestamp ? $pr->completed->timestamp->format('F d, Y') : 'N/A' }}</span>
                            </div>
                        </div>
                    @endif
                    @if($status === 'received')
                        <div class="timeline-item completed">
                            <div class="timeline-marker"></div>
                            <div class="timeline-content">
                                <span class="timeline-title">Received</span>
                                <span class="timeline-date">{{ $pr->received?->timestamp ? $pr->received->timestamp->format('F d, Y') : 'N/A' }}</span>
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Action Button (if completed) -->
            @if($status === 'completed' && !$pr->isReceived())
                <div class="action-section">
                    <form action="{{ route('user.mark-received', $pr->id) }}" method="POST">
                        @csrf
                        <button type="submit" class="btn-success btn-received-full" onclick="return markAsReceived({{ $pr->id }})">
                            Mark as Received
                        </button>
                    </form>
                </div>
            @endif
        </main>
    </div>

    <script src="{{ asset('js/user-script.js') }}"></script>
</body>
</html>
