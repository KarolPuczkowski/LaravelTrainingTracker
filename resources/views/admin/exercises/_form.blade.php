@csrf
<div class="bg-base-200 rounded-box">
    <fieldset class="fieldset bg-base-200 rounded-box w-sm px-4 py-4">
        <label class="label">Excersise name</label>
        <input type="text" name="name" value="{{ old('name', $exercise->name ?? '') }}" class="input" placeholder="Barbell press"/>
        @error('name') <p class="label text-red-600">{{ $message }}</p> @enderror


        <label class="label">Description</label>
        <textarea type="text" name="description" class="textarea">{{ old('description', $exercise->description ?? '') }}</textarea>
        @error('name') <p class="label text-red-600">{{ $message }}</p> @enderror

        <label class="label">Muscles</label>
        <select name="muscles[]" multiple
                class="optgroup">
            @foreach(\App\Models\Muscle::all() as $muscle)
                <option value="{{ $muscle->id }}"
                    @if(isset($exercise) && $exercise->muscles->contains($muscle->id)) selected @endif>
                    {{ $muscle->name }}
                </option>
            @endforeach
        </select>
        @error('muscles') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror

        <label class="label">Equipment</label>
        <input type="text" name="equipment" value="{{ old('equipment', $exercise->equipment ?? '') }}"
            placeholder="e.g. Dumbbell, Barbell, None" class="input">
        @error('equipment') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
    </fieldset>
    <div class="flex space-x-2 p-4">
        <button type="submit"
                class="btn btn-primary">
            {{ $buttonText }}
        </button>
        <a href="{{ route('admin.exercises.index') }}"
        class="btn btn-outline btn-secondary">
            Cancel
        </a>
    </div>
</div>