<x-app-layout>
    <x-slot name="header">
        Add Department
    </x-slot>

    <div class="card">
        <div class="card-header">
            <h2 class="card-title">Create New Department</h2>
        </div>

        <form action="{{ route('departments.store') }}" method="POST">
            @csrf

            @include('departments._form')

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">
                    Save Department
                </button>
                <a href="{{ route('departments.index') }}" class="btn btn-secondary">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</x-app-layout>
