@props(['id' => 'confirmation-modal'])

{{--
Componente: Modal de Confirmación
Utilizado para verificar si el usuario quiere volver al listado perdiendo datos,
o para mostrar errores de validación específicos (con JS).
--}}
<div id="{{ $id }}" class="fixed inset-0 z-[100] hidden items-center justify-center bg-black bg-opacity-50 transition-opacity duration-300 ease-in-out opacity-0" aria-modal="true" role="dialog">
    <div class="bg-white rounded-lg shadow-xl p-6 w-full max-w-md transform transition-all duration-300 ease-in-out scale-95 opacity-0" id="{{ $id }}-panel">
        
        <h3 id="{{ $id }}-title" class="text-xl font-bold leading-6 text-gray-900 mb-4">Confirmar Acción</h3>
        <p id="{{ $id }}-body" class="text-base text-gray-600 mb-6">Si vuelves ahora, los datos no guardados se perderán. ¿Estás seguro de que quieres continuar?</p>
        
        <div class="flex justify-end space-x-3">
            {{-- Botón 1: Cancelar (o Cerrar) --}}
            <button type="button" id="cancel-btn" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-500">
                Permanecer
            </button>
            {{-- Botón 2: Confirmar (o Continuar) --}}
            <a href="#" id="confirm-btn" class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500">
                Volver
            </a>
        </div>
    </div>
</div>