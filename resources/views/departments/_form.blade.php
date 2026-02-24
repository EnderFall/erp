<div class="space-y-4">
	<x-input name="name" label="Name" value="{{ old('name', $department->name ?? '') }}" :error="$errors->first('name')" required />
	<div class="flex items-center gap-3">
		<x-button type="submit">Save</x-button>
		<a href="{{ route('departments.index') }}" class="text-sm font-semibold text-gray-600 hover:text-indigo-600">Cancel</a>
	</div>
</div>
