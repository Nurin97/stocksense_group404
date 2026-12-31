<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-slate-800">Categories</h2>
    </x-slot>

    @if (session('success'))
        <div class="mb-4 rounded-lg bg-green-100 p-3 text-green-800">{{ session('success') }}</div>
    @endif

    @if (auth()->user()->role === 'admin')
        <a href="{{ route('categories.create') }}" class="mb-4 inline-block rounded-lg bg-blue-600 px-4 py-2 text-white">+ Add Category</a>
    @endif

    <div class="overflow-x-auto rounded-lg bg-white shadow">
        <table class="w-full text-left">
            <thead class="bg-slate-50">
                <tr><th class="p-3">Name</th><th class="p-3">Description</th><th class="p-3">Actions</th></tr>
            </thead>
            <tbody>
                @forelse ($categories as $category)
                    <tr class="border-t">
                        <td class="p-3">{{ $category->name }}</td>
                        <td class="p-3">{{ $category->description }}</td>
                        <td class="p-3">
                            @if (auth()->user()->role === 'admin')
                                <a href="{{ route('categories.edit', $category) }}" class="mr-3 text-blue-600">Edit</a>
                                <form method="POST" action="{{ route('categories.destroy', $category) }}" class="inline" onsubmit="return confirm('Delete this category?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="text-red-600">Delete</button>
                                </form>
                            @else
                                View only
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="3" class="p-3 text-slate-500">No categories yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-app-layout>
