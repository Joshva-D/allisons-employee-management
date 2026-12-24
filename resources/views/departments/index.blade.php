<x-app-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            Department Management
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white p-6 shadow-sm rounded-lg">

                <div class="flex justify-between items-center mb-5">

                    <h3 class="text-lg font-semibold">
                        Department List
                    </h3>

                    <button class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                        Add Department
                    </button>

                </div>

                <table class="w-full border-collapse border border-gray-300">

                    <thead class="bg-gray-100">
                        <tr>
                            <th class="border p-3 text-left">ID</th>
                            <th class="border p-3 text-left">Department Name</th>
                            <th class="border p-3 text-left">Description</th>
                            <th class="border p-3 text-left">Created At</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($departments as $department)
                        <tr class="hover:bg-gray-50">

                            <td class="border p-3">
                                {{ $department->id }}
                            </td>

                            <td class="border p-3">
                                {{ $department->name }}
                            </td>

                            <td class="border p-3">
                                {{ $department->description ?? 'N/A' }}
                            </td>

                            <td class="border p-3">
                                {{ $department->created_at->format('d-m-Y') }}
                            </td>

                        </tr>
                        @endforeach
                    </tbody>
                </table>

                <div class="mt-5">
                    {{ $departments->links() }}
                </div>

            </div>

        </div>
    </div>

</x-app-layout>