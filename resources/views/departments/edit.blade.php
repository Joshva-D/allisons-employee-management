<x-app-layout>
    <x-slot name="header">
        Edit Department
    </x-slot>

    <div class="card">
        <div class="card-header">
            <h2 class="card-title">Edit Department</h2>
        </div>

        <form action="{{ route('departments.update', $department) }}" method="POST">
            @csrf
            @method('PUT')

            @include('departments._form', ['department' => $department])

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">
                    Update Department
                </button>
                <a href="{{ route('departments.index') }}" class="btn btn-secondary">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</x-app-layout>
