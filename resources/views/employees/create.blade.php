<x-app-layout>
    <x-slot name="header">
        Add Employee
    </x-slot>

    <div class="card">
        <div class="card-header">
            <h2 class="card-title">Register New Employee</h2>
        </div>

        <form action="{{ route('employees.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            @include('employees._form')

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">
                    Save Employee
                </button>
                <a href="{{ route('employees.index') }}" class="btn btn-secondary">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</x-app-layout>

