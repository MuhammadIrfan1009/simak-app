@props([
    'name',
    'label',
    'type'        => 'text',
    'value'       => '',
    'placeholder' => null,
    'required'    => false,
    'readonly'    => false,
    'disabled'    => false,
    'rows'        => 3,
    'options'     => [],
    'min'         => null,
    'max'         => null,
    'step'        => null,
])

<div>
    <label for="{{ $name }}" class="form-label">
        {{ $label }}
        @if ($required)
            <span class="text-rose-500 ml-0.5">*</span>
        @endif
    </label>

    @if ($type === 'select')
        <select id="{{ $name }}" name="{{ $name }}"
            class="form-input @error($name) border-rose-400 bg-rose-50 @enderror"
            {{ $required ? 'required' : '' }}
            {{ $disabled ? 'disabled' : '' }}>
            <option value="">-- Pilih {{ $label }} --</option>
            @foreach ($options as $optVal => $optLabel)
                <option value="{{ $optVal }}" {{ (string) $value === (string) $optVal ? 'selected' : '' }}>
                    {{ $optLabel }}
                </option>
            @endforeach
        </select>

    @elseif ($type === 'textarea')
        <textarea id="{{ $name }}" name="{{ $name }}" rows="{{ $rows }}"
            placeholder="{{ $placeholder }}"
            class="form-input @error($name) border-rose-400 bg-rose-50 @enderror"
            {{ $required ? 'required' : '' }}
            {{ $readonly ? 'readonly' : '' }}
            {{ $disabled ? 'disabled' : '' }}>{{ $value }}</textarea>

    @else
        <input type="{{ $type }}" id="{{ $name }}" name="{{ $name }}"
            value="{{ $value }}"
            placeholder="{{ $placeholder }}"
            @if ($min !== null) min="{{ $min }}" @endif
            @if ($max !== null) max="{{ $max }}" @endif
            @if ($step !== null) step="{{ $step }}" @endif
            class="form-input {{ $readonly || $disabled ? 'bg-slate-50 text-slate-600 cursor-not-allowed' : '' }} @error($name) border-rose-400 bg-rose-50 @enderror"
            {{ $required ? 'required' : '' }}
            {{ $readonly ? 'readonly' : '' }}
            {{ $disabled ? 'disabled' : '' }}>
    @endif

    @error($name)
        <p class="mt-1.5 text-xs text-rose-600 flex items-center gap-1 font-medium">
            <svg class="h-3.5 w-3.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126Z"/>
            </svg>
            {{ $message }}
        </p>
    @enderror
</div>
