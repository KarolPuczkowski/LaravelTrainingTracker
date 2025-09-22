<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">Muscles</h2>
    </x-slot>

    <div class="py-6 space-y-4">

        <!-- Add Muscle Button -->
        <form action="{{ route('admin.muscles.create') }}" method="GET">
            <button type="submit" class="btn btn-primary">
                Add Muscle
            </button>
        </form>

        <div class="overflow-x-auto bg-base-200 card card-border">
            <table class="table table-zebra w-full">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($muscles as $muscle)
                        <tr>
                            <td>{{ $muscle->id }}</td>
                            <td>{{ $muscle->name }}</td>
                            <td class="flex gap-2">
                                <!-- Edit Button -->
                                <form action="{{ route('admin.muscles.edit', $muscle) }}" method="GET">
                                    <button type="submit" class="btn btn-sm btn-warning">
                                        Edit
                                    </button>
                                </form>
                                <!-- Delete Button -->
                                <form action="{{ route('admin.muscles.destroy', $muscle) }}" method="POST" onsubmit="return confirm('Delete this muscle?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline btn-error">
                                        Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>
