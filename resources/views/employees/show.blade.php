<x-app-layout>
    <x-slot name="header">
        Employee Details
    </x-slot>

    <div class="card">
        <div class="employee-profile-top">
            @if ($employee->profile_photo)
                <img src="{{ asset('storage/' . $employee->profile_photo) }}"
                     alt="{{ $employee->name }}"
                     class="employee-photo-lg">
            @else
                <div class="employee-photo-lg-placeholder">
                    {{ strtoupper(substr($employee->name, 0, 1)) }}
                </div>
            @endif

            <div>
                <h2 class="card-title" style="font-size: 22px; margin-bottom: 6px;">
                    {{ $employee->name }}
                </h2>
                <span class="badge">
                    {{ $employee->department?->name ?? 'No Department' }}
                </span>
            </div>
        </div>

        <div class="detail-grid">
            <div class="detail-item">
                <div class="detail-label">Email Address</div>
                <div class="detail-value">{{ $employee->email }}</div>
            </div>

            <div class="detail-item">
                <div class="detail-label">Phone Number</div>
                <div class="detail-value">{{ $employee->phone ?? 'N/A' }}</div>
            </div>

            <div class="detail-item">
                <div class="detail-label">Age</div>
                <div class="detail-value">{{ $employee->age ?? 'N/A' }}</div>
            </div>

            <div class="detail-item">
                <div class="detail-label">Gender</div>
                <div class="detail-value">{{ ucfirst($employee->gender) }}</div>
            </div>

            <div class="detail-item">
                <div class="detail-label">Department</div>
                <div class="detail-value">{{ $employee->department?->name ?? 'N/A' }}</div>
            </div>

            <div class="detail-item detail-item-full">
                <div class="detail-label">Address</div>
                <div class="detail-value">{{ $employee->address }}</div>
            </div>
        </div>

        <div class="form-actions" style="margin-top: 20px;">
            <a href="{{ route('employees.edit', $employee) }}" class="btn btn-warning">
                Edit Employee
            </a>

            <form action="{{ route('employees.destroy', $employee) }}"
                  method="POST"
                  class="inline-form"
                  onsubmit="return confirm('Are you sure you want to delete this employee?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger">
                    Delete Employee
                </button>
            </form>

            <a href="{{ route('employees.index') }}" class="btn btn-secondary">
                Back to List
            </a>
        </div>
    </div>
</x-app-layout>

