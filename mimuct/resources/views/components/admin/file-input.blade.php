@props(['name', 'label', 'accept', 'required' => false, 'helpText', 'currentUrl' => null, 'maxSize' => '2MB'])

{{--
Componente: Input de Archivo (Para Imágenes y Videos)
Maneja la vista previa, botón de acción y mensajes de error específicos en la interfaz.
--}}
<div class="mb-8">
    <label class="block text-lg font-semibold text-gray-700 mb-4">{{ $label }} @if($required)<span class="text-red-500 ml-1">*</span>@endif</label>
    
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="file-upload-box md:col-start-2 border-2 border-dashed border-gray-300 rounded-lg p-4 text-center hover:border-yellow-500 transition duration-200 flex flex-col items-center justify-between min-h-[250px] relative">
            
            {{-- Input Real (Oculto) --}}
            <input type="file" 
                   name="{{ $name }}" 
                   id="{{ $name }}" 
                   accept="{{ $accept }}" 
                   class="hidden file-input" 
                   data-preview="{{ $name }}-preview" 
                   data-placeholder="{{ $name }}-placeholder" 
                   data-action-btn="{{ $name }}-action-btn" 
                   data-error="{{ $name }}-error" 
                   data-filename="{{ $name }}-filename"
                   data-max-size="{{ $maxSize }}"
                   {{ $required ? 'required' : '' }}
                   >
            
            {{-- Si ya hay una imagen, la mostramos al cargar --}}
            @if($currentUrl)
                <div class="absolute inset-0 bg-gray-100/50 flex items-center justify-center opacity-80 rounded-lg">
                    <i class="fas fa-check-circle text-green-500 text-4xl"></i>
                </div>
                <img id="{{ $name }}-preview" src="{{ $currentUrl }}" alt="Vista previa actual" class="mx-auto max-h-32 w-auto object-contain mb-2 rounded border border-gray-300">
            @else
                {{-- Placeholder Inicial --}}
                <div id="{{ $name }}-placeholder" class="flex flex-col items-center justify-center flex-grow">
                    <svg class="h-12 w-12 text-gray-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"> <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 001.5-1.5V6a1.5 1.5 0 00-1.5-1.5H3.75A1.5 1.5 0 002.25 6v12a1.5 1.5 0 001.5 1.5zm10.5-11.25h.008v.008h-.008V8.25zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z" /> </svg>
                    <p class="mt-2 text-sm text-gray-600">{{ $label }}</p>
                </div>
                <img id="{{ $name }}-preview" src="#" alt="Vista previa imagen" class="hidden mx-auto max-h-32 w-auto object-contain mb-2 rounded border border-gray-300">
            @endif

            <span id="{{ $name }}-filename" class="text-xs text-gray-500 truncate w-full px-2 hidden"></span>
            
            {{-- Mensaje de error de archivo (Formato/Tamaño) --}}
            <p id="{{ $name }}-error" class="text-xs text-red-600 mt-1"></p>

            {{-- Botón de Cargar/Cambiar --}}
            <button type="button" id="{{ $name }}-action-btn" class="btn btn-sm mt-3 w-full action-button load bg-blue-500 hover:bg-blue-600 text-white">Cargar</button>
        </div>
        
        {{-- Texto de ayuda / Formatos permitidos --}}
        <div class="md:col-span-3 text-sm text-gray-500 mt-2">
            {{ $helpText }} (Máx: {{ $maxSize }})
        </div>

    </div>
</div>