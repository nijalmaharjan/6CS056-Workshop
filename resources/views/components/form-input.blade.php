@props(['name', 'label', 'type' => 'text', 'value' => ''])

<div class="mb-5">
    <label for="{{ $name }}" class="mb-1 block text-sm font-medium text-gray-700">{{ $label }}</label>
    {{-- A password field is never refilled with the old value. --}}
    <input type="{{ $type }}" id="{{ $name }}" name="{{ $name }}"
           value="{{ $type === 'password' ? '' : old($name, $value) }}"
           {{ $attributes->class([
               'block w-full rounded-md border bg-white px-3 py-2 text-gray-900 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 focus:outline-none',
               'border-red-500' => $errors->has($name),
               'border-gray-300' => ! $errors->has($name),
           ]) }}>
    @error($name)
        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
    @enderror
</div>
