<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create PR - Procurement System</title>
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
                <h2>Create New Procurement Request</h2>
            </div>

            <!-- Create PR Form -->
            <div class="form-container">
                <form id="createPRForm" action="{{ route('user.store-pr') }}" method="POST" class="pr-form">
                    @csrf
                    <div class="form-group">
                        <label for="procurementType">Procurement Type <span class="required">*</span></label>
                        <select id="procurementType" name="procurement_type" required>
                            <option value="">Select Type</option>
                            <option value="stationery" {{ old('procurement_type') === 'stationery' ? 'selected' : '' }}>Stationery</option>
                            <option value="car_expense" {{ old('procurement_type') === 'car_expense' ? 'selected' : '' }}>Car Expense</option>
                            <option value="driver_expense" {{ old('procurement_type') === 'driver_expense' ? 'selected' : '' }}>Driver Expense</option>
                            <option value="operational_expense" {{ old('procurement_type') === 'operational_expense' ? 'selected' : '' }}>Operational Expense</option>
                        </select>
                        <span class="error-message" id="typeError">@error('procurement_type') {{ $message }} @enderror</span>
                    </div>

                    <div class="form-group">
                        <label for="department">Department <span class="required">*</span></label>
                        <select id="department" name="department_id" required>
                            <option value="">Select Department</option>
                            @foreach($departments as $dept)
                                <option value="{{ $dept->id }}" {{ (old('department_id', $userDepartment?->id) == $dept->id) ? 'selected' : '' }}>
                                    {{ $dept->department_name }}
                                </option>
                            @endforeach
                        </select>
                        <small class="form-hint">@if($userDepartment) Auto-filled from your profile @else Please select your department @endif</small>
                        <span class="error-message" id="departmentError">@error('department_id') {{ $message }} @enderror</span>
                    </div>

                    <div class="form-group">
                        <label for="description">Description <span class="required">*</span></label>
                        <textarea 
                            id="description" 
                            name="description" 
                            rows="6" 
                            placeholder="Please describe the items/work required..."
                            required
                        >{{ old('description') }}</textarea>
                        <span class="error-message" id="descriptionError">@error('description') {{ $message }} @enderror</span>
                    </div>

                    <div class="form-actions">
                        <a href="{{ route('user.dashboard') }}" class="btn-secondary">
                            Cancel
                        </a>
                        <button type="submit" class="btn-primary">
                            Submit PR
                        </button>
                    </div>
                </form>
            </div>
        </main>
    </div>

    <script src="{{ asset('js/user-script.js') }}"></script>
</body>
</html>
