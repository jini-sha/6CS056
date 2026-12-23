@props(['name', 'label', 'options' => [], 'value' => ''])

<div class="mb-4">
    <label class="mb-1 block text-sm font-medium" for="{{ $name }}">{{ $label }}</label>

    <select
        class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 focus:border-[#A3B18A] focus:outline-none focus:ring-2 focus:ring-[#A3B18A]/40"
        id="{{ $name }}"
        name="{{ $name }}"
        {{ $attributes }}
    >
        @foreach($options as $option)
            <option value="{{ $option }}" @selected(old($name, $value) == $option)>
                {{ $option }}
            </option>
        @endforeach
    </select>

    @error($name)
        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
    @enderror
</div>
