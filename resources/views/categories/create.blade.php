<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-slate-800">Add Category</h2>
    </x-slot>

    <form method="POST" action="{{ route('categories.store') }}" class="max-w-xl rounded-lg bg-white p-6 shadow">
        @include('categories.form')
    </form>
</x-app-layout>
