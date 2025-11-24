{{--
    Componente: Footer Público (Responsivo con Acordeón)
    Descripción: Muestra el pie de página con información de contacto, dirección, horario y enlaces a redes sociales.
    Nota: Requiere el script resources/js/public/components/footer.js para funcionar en móvil.
--}}
<footer id="footer-visitanos" class="bg-black text-gray-400 flex-shrink-0 border-t border-white/10 relative z-10">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-6 pt-6 pb-4">
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            
            {{-- COLUMNA 1: Logo y Nombre del Museo (Siempre visible) --}}
            <div class="text-center border-b border-white/10 pb-6 md:border-none md:pb-0">
                <a href="{{ route('home') }}">
                    <img class="h-10 w-auto mx-auto mb-4" src="{{ asset('images/logos/mimu.png') }}" alt="Logo MIMUCT Blanco">
                </a>
                <p class="text-sm max-w-[250px] mx-auto">
                    Museo Intercultural Comunitario "Dr. Ernesto de la Torre Villar".
                </p>
            </div>

            {{-- COLUMNA 2: Visítanos (Acordeón en móvil) --}}
            <div class="text-center border-b border-white/10 pb-4 md:border-none md:pb-0">
                {{-- Botón solo para Móvil --}}
                <button type="button" class="footer-accordion-toggle w-full flex justify-center items-center gap-2 md:hidden py-2 focus:outline-none" data-target="footer-visitanos-content">
                    <span class="text-sm font-semibold text-white uppercase tracking-wider">Visítanos</span>
                    <i class="fas fa-chevron-down text-gray-500 footer-icon transition-transform duration-300"></i>
                </button>
                
                {{-- Título solo para Desktop --}}
                <h4 class="hidden md:block text-sm font-semibold text-white uppercase mb-3 tracking-wider">Visítanos</h4>
                
                {{-- Contenido (Oculto en móvil por defecto) --}}
                <div id="footer-visitanos-content" class="hidden md:block mt-3 md:mt-0">
                    <p class="text-sm mb-3"><strong class="text-gray-200">Dirección:</strong><br>{{ $informacion->direccion ?? 'No especificado' }}</p>
                    <p class="text-sm"><strong class="text-gray-200">Horario:</strong><br>{{ $informacion->horario ?? 'No especificado' }}</p>
                </div>
            </div>

            {{-- COLUMNA 3: Contacto y Síguenos (Acordeón en móvil) --}}
            <div class="text-center">
                {{-- Botón solo para Móvil --}}
                <button type="button" class="footer-accordion-toggle w-full flex justify-center items-center gap-2 md:hidden py-2 focus:outline-none" data-target="footer-contacto-content">
                    <span class="text-sm font-semibold text-white uppercase tracking-wider">Contacto</span>
                    <i class="fas fa-chevron-down text-gray-500 footer-icon transition-transform duration-300"></i>
                </button>

                {{-- Título solo para Desktop --}}
                <h4 class="hidden md:block text-sm font-semibold text-white uppercase mb-3 tracking-wider">Contacto</h4>
                
                {{-- Contenido (Oculto en móvil por defecto) --}}
                <div id="footer-contacto-content" class="hidden md:block mt-3 md:mt-0">
                    <p class="text-sm mb-3"><strong class="text-gray-200">Teléfono:</strong><br>{{ $informacion->telefono ?? 'No especificado' }}</p>
                    
                    <h4 class="text-sm font-semibold text-white uppercase mb-3 tracking-wider mt-5">Síguenos</h4>
                    <div class="flex space-x-4 justify-center pb-4 md:pb-0">
                        {{-- Facebook --}}
                        <a href="https://www.facebook.com/profile.php?id=61577924390170" class="text-gray-400 hover:text-white transition-colors" aria-label="Facebook">
                            <span class="sr-only">Facebook</span>
                            <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path fill-rule="evenodd" d="M22 12c0-5.523-4.477-10-10-10S2 6.477 2 12c0 4.991 3.657 9.128 8.438 9.878v-6.987h-2.54V12h2.54V9.797c0-2.506 1.492-3.89 3.777-3.89 1.094 0 2.238.195 2.238.195v2.46h-1.26c-1.243 0-1.63.771-1.63 1.562V12h2.773l-.443 2.89h-2.33v6.988C18.343 21.128 22 16.991 22 12z" clip-rule="evenodd" /></svg>
                        </a>
                        {{-- Instagram --}}
                        <a href="https://www.instagram.com/museo_mimuct/" class="text-gray-400 hover:text-white transition-colors" aria-label="Instagram">
                            <span class="sr-only">Instagram</span>
                            <i class="fab fa-instagram text-2xl"></i>
                        </a>
                    </div>
                </div>
            </div>

        </div>
        
        {{-- Copyright --}}
        <hr class="border-t border-gray-700 mt-6 mb-6">
        <p class="text-center text-sm text-gray-500">© {{ date('Y') }} Museo Intercultural Comunitario "Dr. Ernesto de la Torre Villar". Todos los derechos reservados.</p>
    </div>
</footer>