@props(['name', 'label', 'type' => 'text', 'value' => ''])

<div class="form-group">
    <label for="{{ $name }}">{{ $label }}</label>
    {{-- A password field is never refilled with the old value. --}}
    <input type="{{ $type }}" id="{{ $name }}" name="{{ $name }}"
           value="{{ $type === 'password' ? '' : old($name, $value) }}" {{ $attributes }}>
    @error($name)
        <p class="error">{{ $message }}</p>
    @enderror
</div>
