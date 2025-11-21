{{--
Partial de Blade: _tabla_registros
Se utiliza para mostrar la tabla de "Visitas de Hoy" y "Resultados de Búsqueda".
--}}
<table class="min-w-full divide-y divide-gray-200">
    
    {{-- CABECERA--}}
    <thead class="bg-gray-50 border-b border-gray-200">
        <tr>
            <th scope="col" class="px-6 py-3 text-center text-xs font-semibold text-gray-600 uppercase tracking-wider">Estado</th>
            <th scope="col" class="px-6 py-3 text-center text-xs font-semibold text-gray-600 uppercase tracking-wider">Imagen</th>
            <th scope="col" class="px-6 py-3 text-center text-xs font-semibold text-gray-600 uppercase tracking-wider">Registrado por</th>
            <th scope="col" class="px-6 py-3 text-center text-xs font-semibold text-gray-600 uppercase tracking-wider">Visitantes</th>
            <th scope="col" class="px-6 py-3 text-center text-xs font-semibold text-gray-600 uppercase tracking-wider">Género (H/M)</th>
            <th scope="col" class="px-6 py-3 text-center text-xs font-semibold text-gray-600 uppercase tracking-wider">Procedencia(s)</th>
            <th scope="col" class="px-6 py-3 text-center text-xs font-semibold text-gray-600 uppercase tracking-wider">Inicio</th>
            <th scope="col" class="px-6 py-3 text-center text-xs font-semibold text-gray-600 uppercase tracking-wider">Fin</th>
            <th scope="col" class="px-6 py-3 text-center text-xs font-semibold text-gray-600 uppercase tracking-wider min-w-[150px]">Acciones</th>
        </tr>
    </thead>
    
    <tbody class="divide-y divide-gray-200">
        @forelse($registros as $registro)
            <tr class="odd:bg-white even:bg-gray-50 hover:bg-yellow-50/50 transition-colors">
                
                {{-- Estado --}}
                <td class="px-6 py-4 whitespace-nowrap text-center align-middle text-base">
                    <span class="px-2 py-1 rounded-full font-bold text-xs inline-block
                                {{ $registro->status == 'activo' ? 'bg-green-100 text-green-800' : 'bg-gray-200 text-gray-700' }}">
                        {{ ucfirst($registro->status) }}
                    </span>
                </td>
                
                {{-- Imagen --}}
                <td class="px-6 py-4 whitespace-nowrap text-center align-middle text-base">
                    @if($registro->foto_url)
                        <img src="{{ asset('storage/' . $registro->foto_url) }}" alt="Evidencia"
                             class="h-16 w-16 rounded-md object-cover inline-block border shadow-md">
                    @else
                        <span class="text-sm text-gray-400">N/A</span>
                    @endif
                </td>
                
                {{-- Registrado por --}}
                <td class="px-6 py-4 whitespace-nowrap text-center align-middle text-base font-medium text-gray-900">
                    <div class="flex items-center justify-center">
                        <i class="fas fa-user-edit text-gray-400 mr-2"></i>
                        <span>{{ $registro->user->name ?? 'N/A' }}</span>
                    </div>
                </td>
                
                {{-- Visitantes --}}
                <td class="px-6 py-4 whitespace-nowrap text-center align-middle text-base text-gray-700">
                    <div class="flex items-center justify-center">
                        <i class="fas fa-users text-gray-400 mr-2"></i>
                        <span>{{ $registro->total_visitantes }} ({{$registro->adultos}} A, {{$registro->menores_edad}} M)</span>
                    </div>
                </td>
                
                {{-- Género --}}
                <td class="px-6 py-4 whitespace-nowrap text-center align-middle text-base text-gray-700">
                    <div class="flex items-center justify-center">
                        <i class="fas fa-venus-mars text-gray-400 mr-2"></i>
                        <span>{{ $registro->hombres }} H / {{ $registro->mujeres }} M</span>
                    </div>
                </td>
                
                {{-- Procedencias --}}
                <td class="px-6 py-4 text-center align-middle text-base text-gray-700 whitespace-normal max-w-xs">
                    <i class="fas fa-map-pin text-gray-400 mr-1"></i>
                    {{ $registro->procedencias->pluck('nombre_lugar')->implode(', ') }}
                </td>
                
                {{-- Hora Inicio --}}
                <td class="px-6 py-4 whitespace-nowrap text-center align-middle text-base text-gray-500">
                    {{ \Carbon\Carbon::parse($registro->hora_inicio)->format('d/m/Y H:i') }}
                </td>
                
                {{-- Hora Fin --}}
                <td class="px-6 py-4 whitespace-nowrap text-center align-middle text-base text-gray-500">
                    {{ $registro->hora_fin ? \Carbon\Carbon::parse($registro->hora_fin)->format('d/m/Y H:i') : 'En curso' }}
                </td>
                
                {{-- ACCIONES (con Policy) --}}
                <td class="px-6 py-4 whitespace-nowrap text-center align-middle text-base font-medium">
                    <div class="flex justify-center items-center space-x-3">
                        
                        {{-- Botón Finalizar (si está activo) --}}
                        @if($registro->status == 'activo')
                            @can('update', $registro)
                                <form action="{{ route('admin.registros.finish', $registro) }}" method="POST" class="inline-block">
                                    @csrf
                                    @method('PATCH')
                                    {{-- Botón unificado estilo "Editar" (Amarillo) --}}
                                    <button type="submit" class="inline-flex items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-base font-medium text-gray-800 bg-yellow-400 hover:bg-yellow-500 transition">Finalizar</button>
                                </form>
                            @else
                                <span class="text-sm text-gray-500 italic">No permitido</span>
                            @endcan
                        @endif

                        {{-- Botón Borrar (Usando componente y Policy) --}}
                        @can('delete', $registro)
                            <x-admin.delete-button 
                                :route="route('admin.registros.destroy', $registro)" 
                                entity="Registro" />
                        @endcan
                        
                    </div>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="9" class="px-6 py-12 text-center text-base text-gray-500">
                    {{ $empty_message }}
                </td>
            </tr>
        @endforelse
    </tbody>
</table>