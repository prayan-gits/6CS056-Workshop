@props(['name', 'label', 'type' => 'text', 'value' => ''])

<div class="mb-4">
    <label class="label" for="{{ $name }}">{{ $label }}</label>
    <input class="input" type="{{ $type }}" id="{{ $name }}" name="{{ $name }}"
           value="{{ old($name, $value) }}" {{ $attributes }}>
    @error($name)
        <p class="error">{{ $message }}</p>
    @enderror
</div>
