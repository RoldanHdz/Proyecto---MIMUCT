{{--
Componente: Modal de Aviso "Fase Beta"
--}}
<div id="beta-modal" class="fixed inset-0 z-[9999] hidden items-center justify-center px-4 font-sans">
    
    <div id="beta-backdrop" class="absolute inset-0 bg-black/90 backdrop-blur-md transition-opacity duration-700 opacity-0"></div>

    <div id="beta-content" class="relative bg-zinc-900/80 border border-yellow-500/20 shadow-[0_0_50px_-12px_rgba(234,179,8,0.3)] rounded-2xl max-w-lg w-full p-8 transform scale-95 opacity-0 transition-all duration-500 cubic-bezier(0.34, 1.56, 0.64, 1)">
             

        <div class="absolute top-0 left-1/2 -translate-x-1/2 w-3/4 h-1 bg-gradient-to-r from-transparent via-yellow-500/50 to-transparent"></div>

        <div class="text-center relative z-10">
            
            <div class="mb-6 relative inline-flex justify-center items-center">
                <div class="absolute inset-0 bg-yellow-500 blur-2xl opacity-20 animate-pulse"></div>
                <div class="w-16 h-16 bg-zinc-800 rounded-full flex items-center justify-center border border-yellow-500/30 shadow-lg shadow-yellow-900/50 relative z-10">
                    <i class="fas fa-flask text-3xl text-yellow-400 animate-bounce-subtle"></i>
                </div>
            </div>

            <h2 class="text-3xl font-bold text-white font-display mb-2 tracking-wide">
                Fase de <span class="text-transparent bg-clip-text bg-gradient-to-r from-yellow-300 to-yellow-600">Prueba</span>
            </h2>
            <p class="text-xs text-yellow-500/70 uppercase tracking-[0.2em] font-bold mb-6">Versión Beta v1.0</p>

            <div class="text-gray-300 text-base leading-relaxed space-y-4 mb-8 text-left bg-black/20 p-4 rounded-xl border border-white/5">
                <p>
                    👋 ¡Hola! Estás navegando en la nueva plataforma digital del museo <strong>MIMUCT</strong>!. 
                </p>
                <p>
                    Estás navegando en una versión preliminar alojada en un servidor de pruebas.
                </p>
                <p>
                    Actualmente estamos realizando pruebas y ajustes. Si notas algún error o tienes alguna sugerencia sobre el diseño o la navegación:
                </p>
                <div class="flex items-start gap-3 text-yellow-100/90 bg-yellow-500/10 p-3 rounded-lg border-l-4 border-yellow-500">
                    <i class="fas fa-comment-dots mt-1"></i>
                    <p class="text-sm italic">
                        "Por favor, compártelo directamente con nuestro personal en el museo. ¡Tu opinión nos ayuda a mejorar!"
                    </p>
                </div>
                <p class="text-xs text-gray-500">
                    * Esta plataforma no cuenta con sistema de comentarios online por el momento.
                </p>
            </div>

            <button id="close-beta-btn" class="group relative w-full sm:w-auto inline-flex items-center justify-center px-8 py-3.5 bg-yellow-500 text-black font-bold text-lg rounded-full overflow-hidden transition-all duration-300 hover:bg-yellow-400 hover:shadow-[0_0_20px_rgba(250,204,21,0.6)] active:scale-95 focus:outline-none focus:ring-4 focus:ring-yellow-500/30">
                <span class="absolute w-0 h-0 transition-all duration-500 ease-out bg-white rounded-full group-hover:w-56 group-hover:h-56 opacity-10"></span>
                <span class="relative flex items-center">
                    Entendido, ¡vamos!
                    <svg class="w-5 h-5 ml-2 -mr-1 transition-transform group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"></path></svg>
                </span>
            </button>
            
        </div>
    </div>
</div>

<style>
    @keyframes bounce-subtle {
        0%, 100% { transform: translateY(-3%); }
        50% { transform: translateY(3%); }
    }
    .animate-bounce-subtle {
        animation: bounce-subtle 2s infinite ease-in-out;
    }
</style>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const modal = document.getElementById('beta-modal');
    const backdrop = document.getElementById('beta-backdrop');
    const content = document.getElementById('beta-content');
    const closeBtn = document.getElementById('close-beta-btn');

    const SESSION_KEY = 'mimuct_beta_welcome_session';

    const showModal = () => {
        modal.classList.remove('hidden');
        modal.classList.add('flex');
        
        setTimeout(() => {
            backdrop.classList.remove('opacity-0');
            content.classList.remove('scale-95', 'opacity-0');
            content.classList.add('scale-100', 'opacity-100');
        }, 50);
    };

    const hideModal = () => {
        backdrop.classList.add('opacity-0');
        content.classList.remove('scale-100', 'opacity-100');
        content.classList.add('scale-95', 'opacity-0');

        setTimeout(() => {
            modal.classList.add('hidden');
            modal.classList.remove('flex');
            sessionStorage.setItem(SESSION_KEY, 'true');
        }, 500); 
    };

    if (!sessionStorage.getItem(SESSION_KEY)) {
        setTimeout(showModal, 1000);
    }

    if (closeBtn) closeBtn.addEventListener('click', hideModal);
    
});
</script>