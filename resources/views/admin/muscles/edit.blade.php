<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">Edit Muscle</h2>
    </x-slot>

    <div class="">
        <form action="{{ route('admin.muscles.update', $muscle) }}" method="POST">
            @csrf
            @method('PUT')
            @include('admin.muscles._form', ['buttonText' => 'Update Muscle'])
        </form>
    </div>
</x-app-layout>
