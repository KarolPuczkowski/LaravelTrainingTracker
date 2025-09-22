<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">Add New Exercise</h2>
    </x-slot>

    <div class="">
        <form method="POST" action="{{ route('admin.exercises.store') }}">
            @include('admin.exercises._form', ['buttonText' => 'Create Exercise'])
        </form>
    </div>
</x-app-layout>
