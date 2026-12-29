@props(['name', 'label', 'type' => 'text', 'value' => null])
<label class="field" style="margin-bottom:14px">
    <span>{{ $label }}</span>
    @if ($type === 'textarea')
        <textarea name="{{ $name }}" rows="3" {{ $attributes->merge(['class' => 'input']) }}>{{ old($name, $value) }}</textarea>
    @else
        <input id="{{ $name }}" name="{{ $name }}" type="{{ $type }}" value="{{ old($name, $value) }}" {{ $attributes->merge(['class' => 'input']) }}>
    @endif
    @error($name)<span class="error">{{ $message }}</span>@enderror
</label>
