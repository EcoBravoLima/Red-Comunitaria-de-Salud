<!-- Barra Superior Limpia e Institucional -->
<div class="bg-brand-900 text-white text-xs py-2 px-4 border-b border-brand-800">
    <div class="max-w-7xl mx-auto flex flex-col sm:flex-row justify-between items-center gap-2">
        <div class="flex items-center gap-4 text-center sm:text-left">
            <span><i class="fa-solid fa-phone-volume text-accent-500 mr-1.5"></i> <strong>Línea Gratuita de Urgencias:</strong> 800-72583-00</span>
            <span class="hidden md:inline text-slate-400">|</span>
            <span class="hidden md:inline"><i class="fa-regular fa-clock text-brand-100 mr-1.5"></i> Lun - Vie: 7:00 a 20:00 hrs</span>
        </div>
        <div class="flex items-center gap-3">
            <span class="bg-emerald-600/90 text-white text-[11px] px-2.5 py-0.5 rounded font-bold uppercase tracking-wider">
                <i class="fa-solid fa-shield-heart mr-1"></i> Servicio 100% Público y Gratuito
            </span>
        </div>
    </div>
</div>

<!-- Header y Navegación Principal -->
<header class="bg-brand-600 shadow-md sticky top-0 z-50 transition-all border-b border-brand-700">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-20">
            
            <!-- Logo -->
            <a href="/" class="flex items-center gap-3 group">
                <div class="w-11 h-11 sm:w-12 sm:h-12 rounded-xl bg-white flex items-center justify-center text-brand-600 shadow-md group-hover:scale-105 transition flex-shrink-0">
                    <i class="fa-solid fa-hospital text-xl sm:text-2xl text-brand-600"></i>
                </div>
                <div>
                    <span class="block text-lg sm:text-2xl font-black text-white tracking-tight leading-none">Clínicas Comunitarias</span>
                    <span class="text-[11px] sm:text-xs text-brand-100 font-semibold tracking-wide">Red de Salud y Atención Integral</span>
                </div>
            </a>

            @include('components.navbar')

            <!-- Botón de Acción Principal (CTA) -->
            <div class="hidden lg:flex items-center">
                <a href="/citas" class="bg-accent-500 hover:bg-accent-600 text-white font-extrabold text-sm px-5 py-3 rounded-xl shadow-lg hover:shadow-xl transition transform hover:-translate-y-0.5 flex items-center gap-2">
                    <i class="fa-solid fa-calendar-check text-base"></i>
                    <span>Agendar Cita</span>
                </a>
            </div>

            <!-- Botón Hamburguesa Móvil -->
            <div class="lg:hidden flex items-center">
                <button id="mobile-menu-btn" type="button" class="text-white hover:text-brand-100 p-2 rounded-lg focus:outline-none focus:ring-2 focus:ring-white transition" aria-expanded="false" aria-label="Abrir menú">
                    <i id="menu-icon" class="fa-solid fa-bars text-2xl"></i>
                </button>
            </div>

        </div>
    </div>

    <!-- Menú Móvil Desplegable -->
    <div id="mobile-menu" class="hidden lg:hidden bg-brand-800 border-t border-brand-500 px-4 pt-3 pb-6 space-y-2 transition-all duration-300">
        <a href="/" class="block px-3 py-2.5 rounded-lg text-base font-bold text-white hover:bg-brand-700 transition {{ request()->is('/') || request()->is('inicio') ? 'bg-brand-900' : '' }}">Inicio</a>
        <a href="/directorio" class="block px-3 py-2.5 rounded-lg text-base font-bold text-white hover:bg-brand-700 transition {{ request()->is('directorio') ? 'bg-brand-900' : '' }}">Hospitales y Clínicas (8)</a>
        <a href="/servicios" class="block px-3 py-2.5 rounded-lg text-base font-bold text-white hover:bg-brand-700 transition {{ request()->is('servicios') ? 'bg-brand-900' : '' }}">Servicios y Especialidades</a>
        <a href="/directorio-medico" class="block px-3 py-2.5 rounded-lg text-base font-bold text-white hover:bg-brand-700 transition {{ request()->is('directorio-medico') ? 'bg-brand-900' : '' }}">Directorio de Doctores (12)</a>
        <a href="/guia-paciente" class="block px-3 py-2.5 rounded-lg text-base font-bold text-white hover:bg-brand-700 transition {{ request()->is('guia-paciente') || request()->is('horarios') ? 'bg-brand-900' : '' }}">Horarios y Requisitos</a>
        <a href="/noticias" class="block px-3 py-2.5 rounded-lg text-base font-bold text-white hover:bg-brand-700 transition {{ request()->is('noticias') ? 'bg-brand-900' : '' }}">Noticias y Catálogo</a>
        <a href="/preguntas" class="block px-3 py-2.5 rounded-lg text-base font-bold text-white hover:bg-brand-700 transition {{ request()->is('preguntas') ? 'bg-brand-900' : '' }}">Preguntas Frecuentes</a>
        <a href="/nosotros" class="block px-3 py-2.5 rounded-lg text-base font-bold text-white hover:bg-brand-700 transition {{ request()->is('nosotros') ? 'bg-brand-900' : '' }}">Nosotros</a>
        <a href="/contacto" class="block px-3 py-2.5 rounded-lg text-base font-bold text-white hover:bg-brand-700 transition {{ request()->is('contacto') ? 'bg-brand-900' : '' }}">Contacto y Buzón</a>
        <div class="pt-3">
            <a href="/citas" class="w-full text-center bg-accent-500 hover:bg-accent-600 text-white font-extrabold py-3.5 rounded-xl block shadow-lg text-base transition">
                <i class="fa-solid fa-calendar-check mr-2"></i> Agendar Cita Médica
            </a>
        </div>
    </div>
</header>
