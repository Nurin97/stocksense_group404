<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-slate-800">Edit Category</h2>
    </x-slot>

    <form method="POST" action="{{ route('categories.update', $category) }}" class="max-w-xl rounded-lg bg-white p-6 shadow">
        @method('PUT')
        @include('categories.form')
    </form>
</x-app-layout>
