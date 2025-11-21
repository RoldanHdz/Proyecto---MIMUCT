@props(['name', 'label', 'type' => 'text', 'placeholder' => '', 'required' => false, 'icon' => null, 'value' => null, 'rows' => 4, 'disabled' => false, 'readonly' => false])

{{--
Componente: Grupo de Inputs Administrativos
Define la estructura estándar para la etiqueta, el campo y el manejo de errores de validación.
Acepta 'disabled' y 'readonly'.
--}}
<div class="space-y-1">
    
    {{-- Etiqueta --}}
    <label for="{{ $name }}" class="flex items-center text-lg font-semibold text-gray-700 mb-2">
        @if($icon)
            <i class="{{ $icon }} w-6 h-6 mr-2 text-indigo-600"></i>
        @endif
        {{ $label }} 
        @if($required)
            <span class="text-red-500 ml-1">*</span>
        @endif
    </label>

    @php
        // Añade clases de Tailwind si el input está deshabilitado
        $disabledClasses = ($disabled || $readonly) ? 'bg-gray-100 cursor-not-allowed' : '';
    @endphp

    {{-- Campo de Entrada (Input o Textarea) --}}
    @if ($type === 'textarea')
        <textarea name="{{ $name }}" 
                  id="{{ $name }}" 
                  rows="{{ $rows }}" 
                  placeholder="{{ $placeholder }}"
                  {{ $required ? 'required' : '' }}
                  {{ $disabled ? 'disabled' : '' }}
                  {{ $readonly ? 'readonly' : '' }}
                  class="shadow-sm focus:ring-yellow-500 focus:border-yellow-500 block w-full text-base border border-gray-300 rounded-md p-3 {{ $disabledClasses }} @error($name) border-red-500 @enderror">{{ old($name, $value) }}</textarea>
    @else
        <input type="{{ $type }}" 
               name="{{ $name }}" 
               id="{{ $name }}" 
               {{ $required ? 'required' : '' }}
               value="{{ old($name, $value) }}" 
               placeholder="{{ $placeholder }}"
               {{ $disabled ? 'disabled' : '' }}
               {{ $readonly ? 'readonly' : '' }}
               class="shadow-sm focus:ring-yellow-500 focus:border-yellow-500 block w-full text-base border border-gray-300 rounded-md p-3 {{ $disabledClasses }} @error($name) border-red-500 @enderror">
    @endif
    
    {{-- Slot de Ayuda (para texto extra) --}}
    @if(isset($help))
        <p class="mt-1 text-xs text-gray-500">{{ $help }}</p>
    @endif

    {{-- Mensaje de Error (Se muestra solo si hay un error para este campo) --}}
    @error($name)
        <p class="mt-1 text-sm text-red-600 font-medium">
            {{ $message }}
        </p>
    @enderror
</div>