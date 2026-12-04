<!-- Footer Institucional Limpio y Formal -->
<footer class="bg-slate-900 text-slate-200 pt-12 pb-8 border-t border-slate-800">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8 mb-10">
            
            <!-- Columna 1: Info Institucional -->
            <div>
                <div class="flex items-center gap-3 mb-4">
                    <div class="w-10 h-10 rounded-lg bg-brand-500 flex items-center justify-center text-white">
                        <i class="fa-solid fa-hospital text-xl"></i>
                    </div>
                    <span class="text-lg font-bold text-white">Clínicas Comunitarias</span>
                </div>
                <p class="text-sm text-slate-300 leading-relaxed mb-4">
                    Red municipal de salud pública dedicada a brindar atención médica oportuna, humana y gratuita para todas las familias de la comunidad.
                </p>
                <div class="p-3 bg-slate-800/80 rounded-xl border border-slate-700 text-xs text-amber-300 font-semibold flex items-center gap-2">
                    <i class="fa-solid fa-shield-halved text-base"></i>
                    <span>Red de Salud Pública Municipal Certificada</span>
                </div>
            </div>

            <!-- Columna 2: Navegación -->
            <div>
                <h4 class="text-sm font-bold uppercase tracking-wider text-white mb-4 border-l-4 border-brand-500 pl-3">Directorio y Vistas</h4>
                <ul class="space-y-2 text-sm">
                    <li><a href="/" class="hover:text-white transition flex items-center gap-2"><i class="fa-solid fa-angle-right text-xs text-brand-400"></i> Inicio</a></li>
                    <li><a href="/directorio" class="hover:text-white transition flex items-center gap-2"><i class="fa-solid fa-angle-right text-xs text-brand-400"></i> 8 Hospitales y Clínicas</a></li>
                    <li><a href="/servicios" class="hover:text-white transition flex items-center gap-2"><i class="fa-solid fa-angle-right text-xs text-brand-400"></i> Especialidades y Consultas</a></li>
                    <li><a href="/directorio-medico" class="hover:text-white transition flex items-center gap-2"><i class="fa-solid fa-angle-right text-xs text-brand-400"></i> 12 Médicos Certificados</a></li>
                    <li><a href="/citas" class="hover:text-white transition flex items-center gap-2"><i class="fa-solid fa-angle-right text-xs text-brand-400"></i> Sistema de Citas</a></li>
                </ul>
            </div>

            <!-- Columna 3: Información al Paciente -->
            <div>
                <h4 class="text-sm font-bold uppercase tracking-wider text-white mb-4 border-l-4 border-brand-500 pl-3">Atención al Usuario</h4>
                <ul class="space-y-2 text-sm">
                    <li><a href="/guia-paciente" class="hover:text-white transition flex items-center gap-2"><i class="fa-solid fa-angle-right text-xs text-brand-400"></i> Horarios de Atención</a></li>
                    <li><a href="/guia-paciente" class="hover:text-white transition flex items-center gap-2"><i class="fa-solid fa-angle-right text-xs text-brand-400"></i> Requisitos para Laboratorio</a></li>
                    <li><a href="/preguntas" class="hover:text-white transition flex items-center gap-2"><i class="fa-solid fa-angle-right text-xs text-brand-400"></i> Preguntas Frecuentes</a></li>
                    <li><a href="/noticias" class="hover:text-white transition flex items-center gap-2"><i class="fa-solid fa-angle-right text-xs text-brand-400"></i> Campañas y Catálogo</a></li>
                    <li><a href="/contacto" class="hover:text-white transition flex items-center gap-2"><i class="fa-solid fa-angle-right text-xs text-brand-400"></i> Buzón de Atención Ciudadana</a></li>
                </ul>
            </div>

            <!-- Columna 4: Contacto y Urgencias -->
            <div>
                <h4 class="text-sm font-bold uppercase tracking-wider text-white mb-4 border-l-4 border-accent-500 pl-3">Canales Oficiales</h4>
                <div class="space-y-2.5 text-sm text-slate-300">
                    <div class="flex items-start gap-2.5">
                        <i class="fa-solid fa-location-dot text-accent-500 mt-1"></i>
                        <span>Av. Salud y Bienestar #450, Centro Cívico Hospitalario</span>
                    </div>
                    <div class="flex items-center gap-2.5">
                        <i class="fa-solid fa-phone text-accent-500"></i>
                        <span>Línea Gratuita: 800-72583-00</span>
                    </div>
                    <div class="flex items-center gap-2.5">
                        <i class="fa-solid fa-envelope text-accent-500"></i>
                        <span>atencion@clinicascomunitarias.gob.mx</span>
                    </div>
                    <div class="pt-2">
                        <span class="inline-block bg-slate-800 text-xs px-3 py-1.5 rounded-lg border border-slate-700 text-emerald-400 font-bold">
                            <i class="fa-solid fa-circle text-[8px] mr-1.5 animate-pulse"></i> Sistema en Línea Activo
                        </span>
                    </div>
                </div>
            </div>

        </div>

        <!-- Barra Inferior de Derechos -->
        <div class="border-t border-slate-800 pt-6 flex flex-col sm:flex-row justify-between items-center text-xs text-slate-400 gap-3">
            <p>&copy; {{ date('Y') }} Red de Clínicas Comunitarias. Prototipo Funcional desarrollado con Laravel y Tailwind CSS.</p>
            <div class="flex gap-4">
                <a href="/nosotros" class="hover:text-white transition">Aviso de Privacidad</a>
                <a href="/guia-paciente" class="hover:text-white transition">Derechos del Paciente</a>
                <a href="/contacto" class="hover:text-white transition">Soporte Técnico</a>
            </div>
        </div>
    </div>
</footer>
