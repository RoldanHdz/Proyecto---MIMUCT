@props(['route', 'entity'])

{{--
    Componente: Botón de Eliminación con Formulario
--}}
<form action="{{ $route }}" method="POST" onsubmit="return confirm('¿Estás seguro de que quieres eliminar esta {{ $entity }}? Esta acción es irreversible.');" class="inline-block">
    @csrf
    @method('DELETE')
    <button type="submit" class="inline-flex items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-base font-medium text-white bg-red-600 hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 transition">
        Eliminar
    </button>
</form>