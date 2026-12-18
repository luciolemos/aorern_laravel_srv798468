@props(['name', 'label', 'type' => 'text', 'required' => false, 'hint' => null, 'options' => null, 'value' => null, 'span' => null])
@php($id = 'f-'.str_replace(['[', ']', '.'], '-', $name))
<div @class([$span])>
    <label class="form-label" for="{{ $id }}">{{ $label }}@if ($required)<span class="text-red-700" aria-hidden="true"> *</span>@endif</label>
    @if ($options !== null)
        <select id="{{ $id }}" name="{{ $name }}" {{ $attributes->merge(['class' => 'form-input']) }} @required($required)>
            <option value="">Selecione</option>
            @foreach ($options as $optValue => $optLabel)
                <option value="{{ $optValue }}" @selected((string) old($name, $value) === (string) $optValue)>{{ $optLabel }}</option>
            @endforeach
        </select>
    @elseif ($type === 'textarea')
        <textarea id="{{ $id }}" name="{{ $name }}" {{ $attributes->merge(['class' => 'form-input', 'rows' => 3]) }} @required($required)>{{ old($name, $value) }}</textarea>
    @elseif ($type === 'password')
        {{-- Senha com o "olhinho" para mostrar o que foi digitado (ver resources/js/app.js) --}}
        <div class="relative">
            <input id="{{ $id }}" name="{{ $name }}" type="password"
                {{ $attributes->merge(['class' => 'form-input pr-11']) }} @required($required)
                @error($name) aria-invalid="true" @enderror>
            <x-password-toggle :for="$id" />
        </div>
    @else
        <input id="{{ $id }}" name="{{ $name }}" type="{{ $type }}" @if ($type !== 'password' && $type !== 'file') value="{{ old($name, $value) }}" @endif
            {{ $attributes->merge(['class' => $type === 'file' ? 'block w-full text-sm text-stone-600 file:mr-3 file:rounded-md file:border-0 file:bg-olive-600 file:px-4 file:py-2 file:text-sm file:font-semibold file:text-white hover:file:bg-olive-700' : 'form-input']) }} @required($required)
            @error($name) aria-invalid="true" @enderror>
    @endif
    @if ($hint)<p class="mt-1 text-xs text-stone-500">{{ $hint }}</p>@endif
    @error($name)<p class="form-error">{{ $message }}</p>@enderror
    @error($name.'.*')<p class="form-error">{{ $message }}</p>@enderror
</div>
