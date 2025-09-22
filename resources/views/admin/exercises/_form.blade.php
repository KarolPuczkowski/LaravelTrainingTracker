@csrf

<fieldset class="fieldset bg-base-200 border-base-300 rounded-box w-xs border p-4">
    <label class="label">Excersise name</label>
    <input type="text" name="name" value="{{ old('name', $exercise->name ?? '') }}" class="input" placeholder="Barbell press"/>
    @error('name') <p class="label text-red-600">{{ $message }}</p> @enderror


    <label class="label">Description</label>
    <textarea type="text" name="description" class="textarea">{{ old('description', $exercise->description ?? '') }}</textarea>
    @error('name') <p class="label text-red-600">{{ $message }}</p> @enderror


</fieldset>

<div class="mb-4">
    <label class="block text-sm font-medium text-gray-700">Muscles</label>
    <select name="muscles[]" multiple
            class="mt-1 block w-full rounded border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500">
        @foreach(\App\Models\Muscle::all() as $muscle)
            <option value="{{ $muscle->id }}"
                @if(isset($exercise) && $exercise->muscles->contains($muscle->id)) selected @endif>
                {{ $muscle->name }}
            </option>
        @endforeach
    </select>
    @error('muscles') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
</div>

<div class="mb-4">
    <label class="block text-sm font-medium text-gray-700">Equipment</label>
    <input type="text" name="equipment" value="{{ old('equipment', $exercise->equipment ?? '') }}"
           placeholder="e.g. Dumbbell, Barbell, None"
           class="mt-1 block w-full rounded border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500">
    @error('equipment') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
</div>

<div class="flex space-x-2">
    <button type="submit"
            class="bg-blue-600 text-white px-4 py-2 rounded shadow hover:bg-blue-700">
        {{ $buttonText }}
    </button>
    <a href="{{ route('admin.exercises.index') }}"
       class="bg-gray-300 px-4 py-2 rounded shadow hover:bg-gray-400">
        Cancel
    </a>
</div>
