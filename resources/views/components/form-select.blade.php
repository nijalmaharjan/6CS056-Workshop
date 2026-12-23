@props(['name', 'label', 'options' => [], 'value' => ''])

<div class="mb-5">
    <label for="{{ $name }}" class="mb-1 block text-sm font-medium text-gray-700">{{ $label }}</label>
    <select id="{{ $name }}" name="{{ $name }}"
            {{ $attributes->class([
                'block w-full rounded-md border bg-white px-3 py-2 text-gray-900 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 focus:outline-none',
                'border-red-500' => $errors->has($name),
                'border-gray-300' => ! $errors->has($name),
            ]) }}>
        @foreach($options as $option)
            <option value="{{ $option }}" @selected(old($name, $value) === $option)>
                {{ $option }}
            </option>
        @endforeach
    </select>
    @error($name)
        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
    @enderror
</div>
