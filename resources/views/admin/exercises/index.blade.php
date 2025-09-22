<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">Exercises</h2>
    </x-slot>

    <div class="py-6 space-y-4">

        <!-- Add Exercise Button -->
        <form action="{{ route('admin.exercises.create') }}" method="GET">
            <button type="submit" class="btn btn-primary">
                Add Exercise
            </button>
        </form>

        <!-- Exercises Table -->
        <div class="overflow-x-auto bg-base-200 card card-border">
            <table class="table table-zebra w-full">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Muscles</th>
                        <th>Equipment</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($exercises as $exercise)
                        <tr>
                            <td>{{ $exercise->name }}</td>
                            <td>{{ $exercise->muscles->pluck('name')->join(', ') }}</td>
                            <td>{{ $exercise->equipment }}</td>
                            <td class="flex gap-2">
                                <!-- Edit Button -->
                                <form action="{{ route('admin.exercises.edit', $exercise) }}" method="GET">
                                    <button type="submit" class="btn btn-sm btn-warning">
                                        Edit
                                    </button>
                                </form>

                                <!-- Delete Button -->
                                <form action="{{ route('admin.exercises.destroy', $exercise) }}" method="POST" onsubmit="return confirm('Delete this exercise?');">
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

        <!-- Pagination -->
        <div>
            {{ $exercises->links() }}
        </div>

    </div>
</x-app-layout>
