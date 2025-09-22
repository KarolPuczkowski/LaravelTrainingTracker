@csrf
<div class="mb-4">
    <label class="block text-sm font-medium text-gray-700">Name</label>
    <input type="text" name="name" value="{{ old('name', $muscle->name ?? '') }}"
           class="mt-1 block w-full rounded border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500">
    @error('name') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
</div>

<div class="flex space-x-2">
    <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded shadow hover:bg-blue-700">
        {{ $buttonText }}
    </button>
    <a href="{{ route('admin.muscles.index') }}" class="bg-gray-300 px-4 py-2 rounded shadow hover:bg-gray-400">Cancel</a>
</div>
