<!-- Navegación Desktop -->
<nav class="hidden lg:flex items-center gap-1.5" aria-label="Navegación principal">
    <a href="/" class="px-3.5 py-2 text-sm font-bold rounded-lg transition-all duration-200 {{ request()->is('/') || request()->is('inicio') ? 'bg-brand-800 text-white shadow-inner' : 'text-white/95 hover:bg-brand-500 hover:text-white' }}">Inicio</a>
    <a href="/directorio" class="px-3.5 py-2 text-sm font-bold rounded-lg transition-all duration-200 {{ request()->is('directorio') ? 'bg-brand-800 text-white shadow-inner' : 'text-white/95 hover:bg-brand-500 hover:text-white' }}">Hospitales y Clínicas</a>
    <a href="/servicios" class="px-3.5 py-2 text-sm font-bold rounded-lg transition-all duration-200 {{ request()->is('servicios') ? 'bg-brand-800 text-white shadow-inner' : 'text-white/95 hover:bg-brand-500 hover:text-white' }}">Servicios</a>
    <a href="/directorio-medico" class="px-3.5 py-2 text-sm font-bold rounded-lg transition-all duration-200 {{ request()->is('directorio-medico') ? 'bg-brand-800 text-white shadow-inner' : 'text-white/95 hover:bg-brand-500 hover:text-white' }}">Doctores</a>
    <a href="/guia-paciente" class="px-3.5 py-2 text-sm font-bold rounded-lg transition-all duration-200 {{ request()->is('guia-paciente') || request()->is('horarios') ? 'bg-brand-800 text-white shadow-inner' : 'text-white/95 hover:bg-brand-500 hover:text-white' }}">Horarios</a>
    <a href="/noticias" class="px-3.5 py-2 text-sm font-bold rounded-lg transition-all duration-200 {{ request()->is('noticias') ? 'bg-brand-800 text-white shadow-inner' : 'text-white/95 hover:bg-brand-500 hover:text-white' }}">Noticias</a>
    <a href="/preguntas" class="px-3.5 py-2 text-sm font-bold rounded-lg transition-all duration-200 {{ request()->is('preguntas') ? 'bg-brand-800 text-white shadow-inner' : 'text-white/95 hover:bg-brand-500 hover:text-white' }}">FAQ</a>
    <a href="/nosotros" class="px-3.5 py-2 text-sm font-bold rounded-lg transition-all duration-200 {{ request()->is('nosotros') ? 'bg-brand-800 text-white shadow-inner' : 'text-white/95 hover:bg-brand-500 hover:text-white' }}">Nosotros</a>
    <a href="/contacto" class="px-3.5 py-2 text-sm font-bold rounded-lg transition-all duration-200 {{ request()->is('contacto') ? 'bg-brand-800 text-white shadow-inner' : 'text-white/95 hover:bg-brand-500 hover:text-white' }}">Contacto</a>
</nav>
