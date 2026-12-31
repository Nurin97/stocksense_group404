@csrf

<label class="block font-medium">Name</label>
<input type="text" name="name" value="{{ old('name', $category->name ?? '') }}" class="mb-1 w-full rounded-lg border-slate-300" required>
@error('name') <p class="text-sm text-red-600">{{ $message }}</p> @enderror

<label class="mt-4 block font-medium">Description</label>
<textarea name="description" rows="3" class="w-full rounded-lg border-slate-300">{{ old('description', $category->description ?? '') }}</textarea>

<div class="mt-4">
    <button class="rounded-lg bg-blue-600 px-4 py-2 text-white">Save</button>
    <a href="{{ route('categories.index') }}" class="ml-3 text-slate-600">Cancel</a>
</div>
