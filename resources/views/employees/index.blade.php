<x-app-layout>
    <x-slot name="header">
        Employee Management
    </x-slot>

    <div class="card">
        <div class="card-header">
            <h2 class="card-title">Employee List</h2>

            <a href="{{ route('employees.create') }}" class="btn btn-primary">
                + Add Employee
            </a>
        </div>

        <div class="toolbar">
            <form action="{{ route('employees.index') }}" method="GET" class="search-form">
                <input
                    id="employee-search"
                    type="text"
                    name="search"
                    value="{{ $search }}"
                    class="search-input"
                    placeholder="Search by name, phone, email, or department..."
                >
                <button type="submit" class="btn btn-primary">Search</button>

                @if ($search !== '')
                    <a href="{{ route('employees.index') }}" class="btn btn-secondary">Clear</a>
                @endif
            </form>
        </div>

        <div class="table-responsive">
            <table class="data-table" id="employees-table">
                <thead>
                    <tr>
                        <th>Photo</th>
                        <th>Name</th>
                        <th>Phone Number</th>
                        <th>Age</th>
                        <th>Department Name</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($employees as $employee)
                        <tr>
                            <td>
                                @if ($employee->profile_photo)
                                    <img
                                        src="{{ asset('storage/' . $employee->profile_photo) }}"
                                        alt="{{ $employee->name }}"
                                        class="avatar-thumb"
                                    >
                                @else
                                    <span class="avatar-placeholder">
                                        {{ strtoupper(substr($employee->name, 0, 1)) }}
                                    </span>
                                @endif
                            </td>
                            <td>{{ $employee->name }}</td>
                            <td>{{ $employee->phone ?? 'N/A' }}</td>
                            <td>{{ $employee->age ?? 'N/A' }}</td>
                            <td>
                                <span class="badge">
                                    {{ $employee->department?->name ?? 'N/A' }}
                                </span>
                            </td>
                            <td>
                                <div class="table-actions">
                                    <a href="{{ route('employees.show', $employee) }}" class="btn btn-secondary btn-sm">
                                        View
                                    </a>
                                    <a href="{{ route('employees.edit', $employee) }}" class="btn btn-warning btn-sm">
                                        Edit
                                    </a>
                                    <form action="{{ route('employees.destroy', $employee) }}"
                                          method="POST"
                                          class="inline-form"
                                          onsubmit="return confirm('Are you sure you want to delete this employee?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">
                                            Delete
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="empty-state">
                                No employees found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $employees->links() }}
    </div>
</x-app-layout>

