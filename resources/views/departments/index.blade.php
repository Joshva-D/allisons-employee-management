<x-app-layout>
    <x-slot name="header">
        Department Management
    </x-slot>

    <div class="card">
        <div class="card-header">
            <h2 class="card-title">Department List</h2>

            <a href="{{ route('departments.create') }}" class="btn btn-primary">
                + Add Department
            </a>
        </div>

        <div class="table-responsive">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Department Name</th>
                        <th>Description</th>
                        <th>Created At</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($departments as $department)
                        <tr>
                            <td>{{ $department->id }}</td>
                            <td>{{ $department->name }}</td>
                            <td>{{ $department->description ?? 'N/A' }}</td>
                            <td>{{ $department->created_at?->format('d-m-Y') }}</td>
                            <td>
                                <div class="table-actions">
                                    <a href="{{ route('departments.edit', $department) }}" class="btn btn-warning btn-sm">
                                        Edit
                                    </a>

                                    <form action="{{ route('departments.destroy', $department) }}"
                                          method="POST"
                                          class="inline-form"
                                          onsubmit="return confirm('Are you sure you want to delete this department?');">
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
                            <td colspan="5" class="empty-state">
                                No departments found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $departments->links() }}
    </div>
</x-app-layout>
