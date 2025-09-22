<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">Add Muscle</h2>
    </x-slot>

    <div class="">
        <form action="{{ route('admin.muscles.store') }}" method="POST">
            @include('admin.muscles._form', ['buttonText' => 'Create Muscle'])
        </form>
    </div>
</x-app-layout>
