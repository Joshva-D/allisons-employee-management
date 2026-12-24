<x-app-layout>
    <x-slot name="header">
        Edit Employee
    </x-slot>

    <div class="card">
        <div class="card-header">
            <h2 class="card-title">Edit Employee Details</h2>
        </div>

        <form action="{{ route('employees.update', $employee) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            @include('employees._form', ['employee' => $employee])

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">
                    Update Employee
                </button>
                <a href="{{ route('employees.index') }}" class="btn btn-secondary">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</x-app-layout>

