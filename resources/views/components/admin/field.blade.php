@props([
    'name',
    'label',
    'type' => 'text',
    'value' => null,
    'required' => false,
    'placeholder' => '',
    'hint' => null,
    'rows' => 5,
    'accept' => null,
])

@php
    $inputValue = old($name, $value);
    $error = $errors->first($name);
    $baseClass = 'w-full rounded-lg border border-line bg-white px-4 py-3 text-ink placeholder:text-slate-400 focus:border-navy-600 focus:ring-2 focus:ring-navy-900/10';
@endphp

<div>
    <label for="{{ $name }}" class="text-sm font-bold text-ink">{{ $label }}@if ($required) <span class="text-gold-600">*</span>@endif</label>

    @if ($type === 'textarea')
        <textarea id="{{ $name }}" name="{{ $name }}" rows="{{ $rows }}" placeholder="{{ $placeholder }}"
                  class="mt-1.5 {{ $baseClass }}">{{ $inputValue }}</textarea>
    @elseif ($type === 'file')
        <input id="{{ $name }}" name="{{ $name }}" type="file" accept="{{ $accept ?? 'image/*' }}"
               class="mt-1.5 w-full rounded-lg border border-line bg-white px-4 py-3 text-sm text-ink file:mr-3 file:rounded-md file:border-0 file:bg-navy-900 file:px-3 file:py-1.5 file:text-sm file:font-bold file:text-white focus:border-navy-600 focus:ring-2 focus:ring-navy-900/10">
    @else
        <input id="{{ $name }}" name="{{ $name }}" type="{{ $type }}" value="{{ $inputValue }}" placeholder="{{ $placeholder }}"
               @if ($type === 'number') min="0" @endif
               class="mt-1.5 {{ $baseClass }}">
    @endif

    @if ($hint && ! $error)
        <p class="mt-1.5 text-xs text-ink-soft">{{ $hint }}</p>
    @endif
    @if ($error)
        <p class="mt-1.5 text-xs font-semibold text-red-600">{{ $error }}</p>
    @endif
</div>
