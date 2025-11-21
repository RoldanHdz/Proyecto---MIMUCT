@props(['title', 'routeBack', 'method' => 'POST', 'action', 'buttonText' => 'Guardar', 'hasFiles' => false])

<div class="py-12">
    <div class="w-full mx-auto sm:px-6 lg:px-8">
        
        <div class="mb-4">
            <a href="{{ $routeBack }}" id="back-button" class="inline-flex items-center px-4 py-2.5 bg-gray-50 border border-gray-300 rounded-lg font-semibold text-sm text-gray-700 uppercase tracking-widest hover:bg-gray-200 transition ease-in-out duration-150 shadow-sm">
                <i class="fas fa-arrow-left w-4 h-4 mr-2"></i>
                Volver al Listado
            </a>
        </div>
        
        <h1 class="text-3xl md:text-4xl font-bold text-gray-800 text-center mb-8">
            {{ $title }}
        </h1>

        <div class="bg-white shadow-2xl sm:rounded-lg border border-gray-200">
            
            @if ($errors->any())
                <div class="mb-4 px-6 pt-6 md:px-8 bg-red-50 rounded-t-lg">
                    <div class="mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg relative shadow-md" role="alert">
                        <strong class="font-bold">¡Uy!</strong>
                        <span class="block sm:inline">Por favor, corrige los problemas indicados en los campos.</span>
                        <ul class="mt-2 list-disc list-inside text-sm">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            @endif

            {{-- Formulario HTML --}}
            <form method="POST" action="{{ $action }}" @if($hasFiles) enctype="multipart/form-data" @endif>
                @csrf
                
                @if($method !== 'POST')
                    @method($method)
                @endif

                {{ $slot }}
                
                {{-- Pie de Formulario con Botón de Guardar --}}
                <div class="flex justify-end p-6 md:p-8 mt-6 border-t border-gray-200">
                    <button type="submit" class="inline-flex justify-center items-center py-3 px-8 border border-transparent shadow-xl text-lg font-bold rounded-lg text-white bg-yellow-500 hover:bg-yellow-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-yellow-400 transition duration-150 ease-in-out transform hover:scale-[1.02]">
                        {{ $buttonText }}
                    </button>
                </div>
            </form>

        </div>
    </div>
</div>