<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">Edit Exercise</h2>
    </x-slot>

    <div class="">
        <form method="POST" action="{{ route('admin.exercises.update', $exercise) }}">
            @csrf
            @method('PUT')
            @include('admin.exercises._form', ['buttonText' => 'Update Exercise'])
        </form>
    </div>
</x-app-layout>
