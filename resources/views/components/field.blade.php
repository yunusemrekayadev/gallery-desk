@props(['name', 'label', 'value' => null, 'type' => 'text', 'help' => null, 'required' => false, 'limit' => null, 'minimum' => null, 'maximum' => null, 'autocomplete' => null])

@php
    $fieldId = 'field-'.$name;
    $invalid = $errors->has($name);
    $description = trim(($help ? $fieldId.'-help ' : '').($invalid ? $fieldId.'-error' : ''));
@endphp
<div {{ $attributes->class(['form-field']) }}>
    <label for="{{ $fieldId }}">{{ $label }}</label>
    @if($type === 'textarea')
        <textarea id="{{ $fieldId }}" name="{{ $name }}" rows="4" @required($required)
            @if($limit) maxlength="{{ $limit }}" @endif
            @if($invalid) aria-invalid="true" @endif @if($description) aria-describedby="{{ $description }}" @endif>{{ old($name, $value) }}</textarea>
    @else
        <input type="{{ $type }}" id="{{ $fieldId }}" name="{{ $name }}" @required($required)
            @if(!in_array($type, ['file', 'password'], true)) value="{{ old($name, $value) }}" @endif
            @if($type === 'file') accept="image/jpeg,image/png,image/webp" @endif
            @if($limit) maxlength="{{ $limit }}" @endif
            @if($minimum !== null) min="{{ $minimum }}" @endif
            @if($maximum !== null) max="{{ $maximum }}" @endif
            @if($autocomplete) autocomplete="{{ $autocomplete }}" @endif
            @if($invalid) aria-invalid="true" @endif @if($description) aria-describedby="{{ $description }}" @endif>
    @endif
    @if($help)
        <p id="{{ $fieldId }}-help" class="field-help">{{ $help }}</p>
    @endif
    @error($name)
        <p id="{{ $fieldId }}-error" class="field-error">{{ $message }}</p>
    @enderror
</div>
