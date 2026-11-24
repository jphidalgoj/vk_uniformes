<section class="vk-location-section w-full bg-gradient-to-b from-white via-[#FCFBFD] to-[#F8F7FA] py-14 sm:py-20 border-t border-gray-100" aria-labelledby="location-heading">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-center">

            <!-- INFORMACIÓN DEL LOCAL -->
            <div class="lg:col-span-5 space-y-6">
                <div>
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider bg-[#331344]/10 text-[#331344]">
                        <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z" />
                        </svg>
                        Punto de Atención
                    </span>
                    <h2 id="location-heading" class="mt-3 text-3xl sm:text-4xl font-extrabold text-[#230C31] tracking-tight">
                        Visita Nuestro Local
                    </h2>
                    <p class="mt-3 text-base text-gray-600 leading-relaxed">
                        Ven a conocer nuestras colecciones de uniformes, scrubs y mandiles profesionales en persona. Pruébate tus prendas favoritas y recibe asesoría para ti o tu equipo.
                    </p>
                </div>

                <!-- CARDS DE CONTACTO Y DETALLES -->
                <div class="space-y-3.5">
                    <!-- Ubicación -->
                    <a href="{{ $mapsUrl }}"
                       target="_blank"
                       rel="noopener noreferrer"
                       class="group flex items-start gap-4 p-4 rounded-2xl bg-white shadow-sm border border-gray-100 hover:border-[#331344]/40 hover:shadow-md transition-all duration-200">
                        <div class="p-3 rounded-xl bg-[#331344]/5 text-[#331344] group-hover:bg-[#331344] group-hover:text-white transition-colors duration-200 shrink-0">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                        </div>
                        <div class="min-w-0 flex-1">
                            <div class="flex items-center justify-between gap-2">
                                <h3 class="text-sm font-bold text-[#230C31] group-hover:text-[#331344]">Dirección del Local</h3>
                                <span class="text-xs text-[#331344] font-semibold opacity-0 group-hover:opacity-100 transition-opacity">Ver mapa ↗</span>
                            </div>
                            <p class="text-sm text-gray-600 mt-0.5">{{ $city }}</p>
                            <p class="text-xs text-gray-400 mt-0.5">Toca para abrir la ruta en Google Maps</p>
                        </div>
                    </a>

                    <!-- Horarios -->
                    <div class="flex items-start gap-4 p-4 rounded-2xl bg-white shadow-sm border border-gray-100">
                        <div class="p-3 rounded-xl bg-[#331344]/5 text-[#331344] shrink-0">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-sm font-bold text-[#230C31]">Horario de Atención</h3>
                            <p class="text-sm text-gray-600 mt-0.5">Lunes a Sábado</p>
                            <p class="text-xs text-gray-500">Asesoría directa y toma de pedidos</p>
                        </div>
                    </div>
                </div>

                <!-- BOTONES DE ACCIÓN -->
                <div class="pt-2 flex flex-col sm:flex-row gap-3">
                    <a href="{{ $mapsUrl }}"
                       target="_blank"
                       rel="noopener noreferrer"
                       class="inline-flex items-center justify-center gap-2.5 px-6 py-3.5 rounded-full bg-[#331344] hover:bg-[#230C31] text-white font-bold text-sm shadow-lg shadow-[#331344]/25 hover:shadow-xl hover:shadow-[#331344]/35 transition-all duration-300 hover:scale-[1.02] active:scale-[0.98]">
                        <svg class="w-5 h-5 fill-current" viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z"/>
                        </svg>
                        <span>Cómo llegar en Google Maps ↗</span>
                    </a>

                    @if ($whatsappUrl)
                        <a href="{{ $whatsappUrl }}"
                           target="_blank"
                           rel="noopener noreferrer"
                           class="inline-flex items-center justify-center gap-2 px-5 py-3.5 rounded-full bg-[#25D366] hover:bg-[#20ba59] text-white font-bold text-sm shadow-md shadow-[#25D366]/25 transition-all duration-300 hover:scale-[1.02]">
                            <svg class="w-5 h-5 fill-current" viewBox="0 0 24 24" aria-hidden="true">
                                <path d="M12.04 2C6.58 2 2.13 6.45 2.13 11.91C2.13 13.66 2.59 15.36 3.45 16.86L2.05 22L7.3 20.62C8.75 21.41 10.38 21.83 12.04 21.83C17.5 21.83 21.95 17.38 21.95 11.92C21.95 9.27 20.92 6.78 19.05 4.91C17.18 3.03 14.69 2 12.04 2ZM12.05 3.67C14.25 3.67 16.31 4.53 17.87 6.09C19.42 7.65 20.28 9.72 20.28 11.92C20.28 16.46 16.58 20.15 12.04 20.15C10.56 20.15 9.11 19.76 7.85 19.01L7.55 18.83L4.43 19.65L5.26 16.61L5.06 16.29C4.24 14.99 3.8 13.47 3.8 11.91C3.81 7.37 7.5 3.67 12.05 3.67ZM8.53 7.33C8.37 7.33 8.1 7.39 7.87 7.64C7.65 7.89 7.02 8.48 7.02 9.68C7.02 10.88 7.9 12.03 8.02 12.19C8.14 12.35 9.74 14.84 12.22 15.91C14.28 16.8 14.7 16.62 15.16 16.58C15.62 16.54 16.64 15.97 16.85 15.38C17.06 14.79 17.06 14.28 17 14.18C16.94 14.07 16.78 14.01 16.54 13.89C16.3 13.77 15.11 13.19 14.89 13.1C14.67 13.01 14.51 12.97 14.35 13.22C14.19 13.47 13.73 14.01 13.59 14.17C13.45 14.33 13.31 14.35 13.07 14.23C12.83 14.11 12.05 13.86 11.13 13.04C10.41 12.4 9.92 11.61 9.8 11.41C9.68 11.2 9.79 11.09 9.91 10.97C10.02 10.86 10.15 10.69 10.27 10.55C10.39 10.41 10.43 10.31 10.51 10.15C10.59 9.98 10.55 9.84 10.49 9.72C10.43 9.6 9.96 8.44 9.76 7.96C9.57 7.5 9.38 7.56 9.22 7.55C9.07 7.55 8.91 7.54 8.75 7.54C8.59 7.54 8.37 7.6 8.19 7.8Z"/>
                            </svg>
                            <span>Consultar al WhatsApp</span>
                        </a>
                    @endif
                </div>
            </div>

            <!-- MAPA INTERACTIVO -->
            <div class="lg:col-span-7">
                <div class="relative rounded-3xl overflow-hidden shadow-2xl border border-gray-200/90 bg-gray-100 aspect-[16/11] sm:aspect-[16/10]">
                    <!-- Google Maps Iframe -->
                    <iframe
                        src="{{ $embedUrl }}"
                        width="100%"
                        height="100%"
                        style="border:0;"
                        allowfullscreen=""
                        loading="lazy"
                        referrerpolicy="strict-origin-when-cross-origin"
                        title="Ubicación de {{ $businessName }} en Google Maps"
                        class="w-full h-full object-cover">
                    </iframe>

                    <!-- Botón overlay flotante sobre el mapa para abrir en Google Maps -->
                    <a href="{{ $mapsUrl }}"
                       target="_blank"
                       rel="noopener noreferrer"
                       aria-label="Abrir mapa en pantalla completa en Google Maps"
                       class="absolute bottom-4 right-4 z-10 inline-flex items-center gap-2 px-4 py-2.5 rounded-2xl bg-white/95 hover:bg-white text-[#230C31] text-xs font-bold shadow-lg hover:shadow-xl backdrop-blur-md transition-all duration-200 hover:scale-105 border border-gray-100">
                        <svg class="w-4 h-4 text-red-600 fill-current" viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z"/>
                        </svg>
                        <span>Abrir en Google Maps ↗</span>
                    </a>
                </div>
            </div>

        </div>
    </div>
</section>
