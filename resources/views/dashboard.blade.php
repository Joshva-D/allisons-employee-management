<x-app-layout>
    <x-slot name="header">
        Dashboard
    </x-slot>

    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-label">Total Employees</div>
            <div class="stat-value">{{ $employeeCount }}</div>
        </div>

        <div class="stat-card">
            <div class="stat-label">Total Departments</div>
            <div class="stat-value">{{ $departmentCount }}</div>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h2 class="card-title">Welcome, {{ Auth::user()->name }}</h2>
        </div>

        <p style="margin-top: 0; color: #4b5563;">
            Use the sidebar menu to manage employees and departments.
        </p>

        <div class="form-actions">
            <a href="{{ route('employees.index') }}" class="btn btn-primary">
                Manage Employees
            </a>
            <a href="{{ route('departments.index') }}" class="btn btn-secondary">
                Manage Departments
            </a>
        </div>
    </div>
</x-app-layout>
