@props(['name', 'label', 'value' => ''])

<div class="mb-4">
    <label class="mb-1 block text-sm font-medium" for="{{ $name }}">{{ $label }}</label>
    <textarea class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 focus:border-[#A3B18A] focus:outline-none focus:ring-2 focus:ring-[#A3B18A]/40" id="{{ $name }}" name="{{ $name }}" {{ $attributes }}>{{ old($name, $value) }}</textarea>
    @error($name)
        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
    @enderror
</div>
