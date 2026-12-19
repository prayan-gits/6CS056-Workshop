@props(['name', 'label', 'value' => ''])

<div class="mb-4">
    <label class="label" for="{{ $name }}">{{ $label }}</label>
    <textarea class="input" id="{{ $name }}" name="{{ $name }}" {{ $attributes }}>{{ old($name, $value) }}</textarea>
    @error($name)
        <p class="error">{{ $message }}</p>
    @enderror
</div>
