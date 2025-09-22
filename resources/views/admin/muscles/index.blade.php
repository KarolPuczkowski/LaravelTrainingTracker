<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">Muscles</h2>
    </x-slot>

    <div class="">
        <a href="{{ route('admin.muscles.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded mb-4 inline-block">Add Muscle</a>

        <div class="overflow-x-auto">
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
                                    <button type="submit" class="btn btn-sm btn-error">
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
