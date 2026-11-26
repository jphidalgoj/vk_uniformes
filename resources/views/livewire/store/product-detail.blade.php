<div class="store-detail min-h-screen bg-white" x-data="{ showSizeModal: false }">
    <!-- =====================================
         CONTENEDOR PRINCIPAL
    ====================================== -->
    <main class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:py-10">

        <!-- NAVEGACIÓN -->
        <nav aria-label="Ruta de navegación" class="mb-8 flex flex-wrap items-center gap-2 text-xs text-[#716779]">
            <a href="{{ route('home') }}" class="hover:text-[#331344]">Inicio</a>
            <span>/</span>
            <a href="{{ route('store.catalog') }}" class="hover:text-[#331344]">Catálogo</a>
            <span>/</span>
            <a href="{{ route('store.category', $product->category->slug) }}" class="hover:text-[#331344]">
                {{ $product->category->name }}
            </a>
            <span>/</span>
            <span class="font-medium text-[#331344]">{{ $product->name }}</span>
        </nav>

        <!-- =====================================
             FOTOGRAFÍAS E INFORMACIÓN
        ====================================== -->
        <div class="grid gap-9 lg:grid-cols-2 lg:gap-14">

            <!-- GALERÍA DE FOTOGRAFÍAS -->
            <section class="min-w-0">
                <div class="relative aspect-[4/5] overflow-hidden rounded-3xl bg-[#F8F7FA] shadow-sm">
                    @if ($activeImage)
                        <img
                            wire:key="main-image-{{ $activeImage->id }}"
                            src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($activeImage->path) }}"
                            alt="{{ $activeImage->alt_text ?: $product->name }}"
                            class="product-detail-photo h-full w-full object-cover transition duration-300"
                        >
                    @else
                        <div class="flex h-full items-center justify-center text-6xl font-bold text-[#B7A8C1]">
                            VK
                        </div>
                    @endif

                    <!-- ETIQUETAS -->
                    <div class="absolute left-4 top-4 flex flex-col gap-2 z-10">
                        @if (! $hasStock)
                            <span class="rounded-full bg-[#230C31] px-4 py-1.5 text-xs font-bold text-white shadow-sm">
                                Agotado
                            </span>
                        @elseif ($product->compare_price && $product->compare_price > $product->price)
                            <span class="rounded-full bg-[#331344] px-4 py-1.5 text-xs font-bold text-white shadow-sm">
                                Oferta
                            </span>
                        @elseif ($product->is_featured)
                            <span class="rounded-full bg-white px-4 py-1.5 text-xs font-bold text-[#331344] shadow-sm">
                                Destacado
                            </span>
                        @endif
                    </div>
                </div>

                <!-- MINIATURAS (HASTA 8 FOTOS) -->
                @if ($images->isNotEmpty())
                    <div class="mt-4 flex gap-3 overflow-x-auto pb-2">
                        @foreach ($images as $image)
                            <button
                                type="button"
                                wire:key="thumbnail-{{ $image->id }}"
                                wire:click="selectImage({{ $image->id }})"
                                aria-label="Ver fotografía {{ $loop->iteration }}"
                                aria-pressed="{{ $activeImage?->id === $image->id ? 'true' : 'false' }}"
                                class="h-24 w-20 shrink-0 overflow-hidden rounded-2xl border-2 transition {{ $activeImage?->id === $image->id ? 'border-[#331344] ring-2 ring-[#331344]/20 scale-105' : 'border-[#EAEBEE] hover:border-[#9998A6]' }}">
                                <img
                                    src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($image->path) }}"
                                    alt="{{ $image->alt_text ?: $product->name }}"
                                    loading="lazy"
                                    class="h-full w-full object-cover"
                                >
                            </button>
                        @endforeach
                    </div>
                @endif
            </section>

            <!-- INFORMACIÓN DEL PRODUCTO -->
            <section class="min-w-0 lg:pt-2 space-y-6">

                <!-- CATEGORÍA -->
                <div>
                    <a href="{{ route('store.category', $product->category->slug) }}"
                       class="text-xs font-bold uppercase tracking-[0.2em] text-[#563369]">
                        {{ $product->category->name }}
                    </a>

                    <!-- NOMBRE -->
                    <h1 class="mt-2 text-3xl font-bold leading-tight tracking-tight text-[#230C31] sm:text-4xl">
                        {{ $product->name }}
                    </h1>

                    <!-- PRECIO -->
                    <div class="mt-4 flex flex-wrap items-center gap-4">
                        <span class="text-3xl font-extrabold text-[#331344]">
                            ${{ number_format($product->price, 2) }}
                        </span>

                        @if ($product->compare_price && $product->compare_price > $product->price)
                            <span class="text-xl text-gray-400 line-through">
                                ${{ number_format($product->compare_price, 2) }}
                            </span>
                        @endif
                    </div>

                    <p class="mt-1 text-xs text-[#817689]">
                        Precio unitario en dólares estadounidenses.
                    </p>
                </div>

                <!-- DESCRIPCIÓN -->
                @if ($product->description)
                    <div class="border-t border-[#EAEBEE] pt-5">
                        <h2 class="text-sm font-bold text-[#230C31]">Descripción</h2>
                        <p class="mt-2 whitespace-pre-line text-sm leading-relaxed text-[#716779]">{{ $product->description }}</p>
                    </div>
                @endif

                <!-- =====================================
                     SELECCIÓN DE VARIANTES
                ====================================== -->
                <div class="space-y-6 border-t border-[#EAEBEE] pt-6">
                    <h2 class="text-base font-bold text-[#230C31]">
                        Configura tu uniforme
                    </h2>

                    <!-- COLOR (SOLO SI TIENE COLORES DEFINIDOS) -->
                    @if ($colors->isNotEmpty())
                        <div>
                            <div class="flex items-center justify-between mb-3">
                                <p class="text-sm font-semibold text-[#230C31]">
                                    Color: <span class="font-bold text-[#563369]">{{ $selectedColor ?: 'Selecciona un color' }}</span>
                                </p>
                                <span wire:loading wire:target="selectColor,selectedColor" class="text-xs font-semibold text-purple-600 animate-pulse">
                                    Cambiando color…
                                </span>
                            </div>

                            <div class="product-color-options" role="group" aria-label="Selecciona un color">
                                @foreach ($variants->filter(fn ($v) => !empty($v->color_name))->unique('color_name') as $variant)
                                    <button type="button" 
                                        wire:key="color-btn-{{ $variant->id }}"
                                        wire:click="selectColor({{ Illuminate\Support\Js::from($variant->color_name) }})"
                                        aria-pressed="{{ $selectedColor === $variant->color_name ? 'true' : 'false' }}"
                                        class="product-color-option transition hover:border-[#331344]">
                                        <span class="color-dot" style="--swatch: {{ preg_match('/^#[0-9a-fA-F]{6}$/', $variant->color_hex ?? '') ? $variant->color_hex : '#dce1e7' }}"></span>
                                        <span class="font-medium">{{ $variant->color_name }}</span>
                                    </button>
                                @endforeach
                            </div>

                            @if ($selectedColor && !$images->contains('color_name', $selectedColor))
                                <p class="mt-2 text-xs text-gray-500 italic">
                                    {{ $images->isEmpty() ? 'Todavía no hay fotografías de este color.' : 'Fotografías de referencia. Este color aún no tiene fotos propias.' }}
                                </p>
                            @endif
                        </div>
                    @else
                        <!-- ESTILO PERSONALIZADO SIN COLOR -->
                        <div class="rounded-2xl border border-purple-100 bg-purple-50/50 p-4">
                            <p class="text-xs font-semibold text-[#331344]">
                                ✦ Prenda con estilo personalizado
                            </p>
                            <p class="mt-1 text-xs text-gray-600">
                                Este modelo se elabora bajo diseño exclusivo. Selecciona tu talla abajo para cotizar o consultar disponibilidad directamente.
                            </p>
                        </div>
                    @endif

                    <!-- SELECCIÓN DE TALLA (DISEÑO TILES COMO EN IMAGEN 4) -->
                    <div>
                        <div class="mb-3 flex items-center justify-between">
                            <span class="text-sm font-bold text-[#230C31]">
                                Seleccionar una talla
                            </span>
                            <button
                                type="button"
                                @click="showSizeModal = true"
                                class="text-xs font-semibold text-[#563369] underline cursor-pointer hover:text-[#230C31] transition-colors inline-flex items-center gap-1 focus:outline-none focus:ring-2 focus:ring-[#331344]/30 rounded px-1 py-0.5">
                                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 3.75v4.5m0-4.5h4.5m-4.5 0L9 9M3.75 20.25v-4.5m0 4.5h4.5m-4.5 0L9 15M20.25 3.75h-4.5m4.5 0v4.5m0-4.5L15 9m5.25 11.25h-4.5m4.5 0v-4.5m0 4.5L15 15" />
                                </svg>
                                Tabla de tamaños
                            </button>
                        </div>

                        @if ($sizes->isNotEmpty())
                            <div class="grid grid-cols-4 gap-2 sm:grid-cols-6 md:grid-cols-8" role="radiogroup" aria-label="Tallas disponibles">
                                @foreach ($sizes as $sizeItem)
                                    @php
                                        $sizeObj = (object) $sizeItem;
                                        $sizeName = $sizeObj->size;
                                        $isSelected = $selectedSize === $sizeName;
                                        $isOutOfStock = (int) $sizeObj->stock === 0;
                                    @endphp
                                    <button
                                        type="button"
                                        wire:key="size-tile-{{ $sizeObj->id }}-{{ $sizeName }}"
                                        wire:click="selectSize('{{ $sizeName }}')"
                                        role="radio"
                                        aria-checked="{{ $isSelected ? 'true' : 'false' }}"
                                        title="Talla {{ $sizeName }}{{ $isOutOfStock ? ' (Sin stock en este momento)' : ' (Disponible)' }}"
                                        class="group relative flex h-12 items-center justify-center rounded-xl border text-sm font-bold transition-all duration-200
                                            {{ $isSelected 
                                                ? 'border-2 border-[#230C31] bg-white text-[#230C31] shadow-sm ring-1 ring-[#230C31]' 
                                                : ($isOutOfStock 
                                                    ? 'border-gray-200 bg-gray-50/90 text-gray-400 hover:border-gray-300' 
                                                    : 'border-gray-300 bg-white text-gray-800 hover:border-[#230C31] hover:text-[#230C31]') }}">
                                        
                                        <span>{{ $sizeName }}</span>

                                        @if ($isOutOfStock)
                                            <!-- LÍNEA DIAGONAL TACHADO CUANDO NO HAY STOCK (COMO EN IMAGEN 4) -->
                                            <svg class="pointer-events-none absolute inset-0 h-full w-full stroke-gray-300/80" preserveAspectRatio="none" viewBox="0 0 100 100" fill="none">
                                                <line x1="0" y1="100" x2="100" y2="0" stroke-width="1.5" />
                                            </svg>
                                        @endif
                                    </button>
                                @endforeach
                            </div>
                            <p class="mt-2.5 text-xs text-gray-500">
                                Ajuste de tamaño profesional. Confeccionado para durabilidad y máxima comodidad en tu jornada laboral.
                            </p>
                        @else
                            <p class="text-xs text-gray-500 italic">No hay tallas disponibles en este momento.</p>
                        @endif
                    </div>

                    <!-- ESTADO DE DISPONIBILIDAD -->
                    <div class="rounded-2xl border border-[#E3DCE7] bg-[#F8F7FA] p-4" aria-live="polite">
                        @if (! $hasStock)
                            <p class="text-sm font-bold text-red-700">Producto agotado</p>
                            <p class="mt-1 text-xs text-[#716779]">Actualmente no hay unidades disponibles en inventario.</p>
                        @elseif ($selectedVariant)
                            @if ($selectedVariant->stock > 0)
                                <p class="text-sm font-bold text-green-700">✓ Disponible para entrega o confección</p>
                                <p class="mt-1 text-xs text-[#716779]">
                                    Existencias: {{ $selectedVariant->stock }} unidades en talla {{ $selectedVariant->size }}
                                    {{ $selectedVariant->color_name ? 'y color '.$selectedVariant->color_name : '' }}.
                                </p>
                            @else
                                <p class="text-sm font-bold text-amber-700">Talla agotada en este momento</p>
                                <p class="mt-1 text-xs text-[#716779]">Puedes consultar por WhatsApp para solicitar confección personalizada.</p>
                            @endif
                        @else
                            <p class="text-sm font-medium text-[#331344]">
                                {{ $colors->isEmpty() ? 'Selecciona una talla para continuar' : ($selectedColor === '' ? 'Selecciona color y talla para consultar' : 'Selecciona una talla disponible') }}
                            </p>
                            <p class="mt-1 text-xs text-[#716779]">
                                Te mostraremos la disponibilidad exacta para cotizar de inmediato.
                            </p>
                        @endif
                    </div>
                </div>

                <!-- =====================================
                     SOLICITUDES Y CONSULTAS POR WHATSAPP
                ====================================== -->
                <section class="space-y-4 border-t border-[#EAEBEE] pt-6">
                    <div>
                        <span class="text-xs font-bold uppercase tracking-[0.15em] text-[#563369]">
                            Atención directa VK Uniformes
                        </span>
                        <h2 class="mt-1 text-xl font-bold text-[#230C31]">
                            ¿Te interesa este uniforme?
                        </h2>
                    </div>

                    @if ($whatsappEnabled)
                        <!-- SOLICITAR COTIZACIÓN -->
                        @if ($quotationUrl)
                            <a
                                href="{{ $quotationUrl }}"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="flex min-h-14 w-full items-center justify-center gap-3 rounded-xl bg-[#331344] px-5 text-center text-sm font-bold text-white shadow-md transition hover:bg-[#563369]">
                                <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9 L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5 a8.48 8.48 0 0 1 8 8z"/>
                                </svg>
                                Solicitar cotización por WhatsApp
                            </a>
                        @else
                            <button
                                type="button"
                                onclick="document.querySelector('[role=radiogroup]')?.scrollIntoView({behavior: 'smooth'})"
                                class="flex min-h-14 w-full items-center justify-center rounded-xl bg-[#525252] px-5 text-center text-sm font-bold tracking-wider uppercase text-white shadow-sm transition hover:bg-[#3f3f3f]">
                                SELECCIONAR UN TAMAÑO
                            </button>
                        @endif

                        <!-- CONSULTAR MÁS INFORMACIÓN (SIEMPRE DISPONIBLE) -->
                        <a
                            href="{{ $informationUrl }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="flex min-h-12 w-full items-center justify-center gap-2 rounded-xl border-2 border-[#331344] bg-white px-5 text-center text-sm font-bold text-[#331344] transition hover:bg-[#F8F7FA]">
                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="12" r="10"></circle>
                                <path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3"></path>
                                <line x1="12" y1="17" x2="12.01" y2="17"></line>
                            </svg>
                            Consultar información general por WhatsApp
                        </a>

                        <p class="text-center text-xs text-[#817689]">
                            Se abrirá WhatsApp con el producto y datos de tu selección listos para enviar.
                        </p>
                    @endif
                </section>

                <a href="{{ route('store.catalog') }}"
                   class="mt-4 inline-flex min-h-11 w-full items-center justify-center rounded-xl border border-gray-200 px-6 text-xs font-semibold text-[#716779] transition hover:bg-gray-50 hover:text-[#230C31]">
                    ← Volver al catálogo completo
                </a>
            </section>
        </div>
    </main>

    <!-- =====================================
         MODAL: TABLA DE TAMAÑOS / MEDIDAS
    ====================================== -->
    <div
        x-cloak
        x-show="showSizeModal"
        @keydown.escape.window="showSizeModal = false"
        class="fixed inset-0 z-50 overflow-y-auto"
        role="dialog"
        aria-modal="true"
        aria-labelledby="size-modal-title">

        <!-- Backdrop oscurecido con efecto blur -->
        <div
            x-show="showSizeModal"
            x-transition:enter="ease-out duration-300"
            x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100"
            x-transition:leave="ease-in duration-200"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
            @click="showSizeModal = false"
            class="fixed inset-0 bg-black/60 backdrop-blur-sm transition-opacity"
            aria-hidden="true">
        </div>

        <!-- Contenedor centrado y adaptado para móviles -->
        <div class="flex min-h-full items-center justify-center p-3 sm:p-6 text-center">
            <div
                x-show="showSizeModal"
                x-transition:enter="ease-out duration-300"
                x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                x-transition:leave="ease-in duration-200"
                x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
                x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                @click.stop
                class="relative w-full max-w-2xl sm:max-w-3xl transform overflow-hidden rounded-2xl sm:rounded-3xl bg-white text-left shadow-2xl transition-all border border-gray-100 my-4">

                <!-- Encabezado del modal -->
                <div class="flex items-center justify-between border-b border-gray-100 px-4 py-3.5 sm:px-6 sm:py-4 bg-white">
                    <div class="flex items-center gap-2.5">
                        <div class="flex h-9 w-9 sm:h-10 sm:w-10 items-center justify-center rounded-xl bg-[#331344]/10 text-[#331344]">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 3.75v4.5m0-4.5h4.5m-4.5 0L9 9M3.75 20.25v-4.5m0 4.5h4.5m-4.5 0L9 15M20.25 3.75h-4.5m4.5 0v4.5m0-4.5L15 9m5.25 11.25h-4.5m4.5 0v-4.5m0 4.5L15 15" />
                            </svg>
                        </div>
                        <div>
                            <h3 id="size-modal-title" class="text-base sm:text-lg font-bold text-[#230C31]">
                                Tabla de tamaños
                            </h3>
                            <p class="text-[11px] sm:text-xs text-gray-500">Guía oficial de medidas en centímetros</p>
                        </div>
                    </div>

                    <button
                        type="button"
                        @click="showSizeModal = false"
                        class="flex h-9 w-9 items-center justify-center rounded-full bg-gray-100 text-gray-500 hover:bg-gray-200 hover:text-gray-900 transition-colors focus:outline-none focus:ring-2 focus:ring-[#331344]/30"
                        aria-label="Cerrar modal">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <!-- Contenido con la imagen de la tabla de medidas -->
                <div class="p-3 sm:p-6 bg-[#FAF9FB]">
                    <div class="overflow-x-auto rounded-xl sm:rounded-2xl bg-white p-1.5 sm:p-3 shadow-sm border border-gray-100">
                        <img
                            src="{{ asset('images/tabla-de-medidas.jpg') }}"
                            alt="Tabla de tamaños y medidas VK Uniformes"
                            class="w-full h-auto min-w-[280px] rounded-lg sm:rounded-xl object-contain mx-auto"
                            loading="lazy"
                        >
                    </div>

                    <!-- Nota explicativa -->
                    <div class="mt-3.5 flex items-start gap-2.5 rounded-xl bg-purple-50/70 p-3 text-xs text-[#563369]">
                        <svg class="h-4 w-4 shrink-0 text-[#563369] mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M11.25 11.25l.041-.02a.75.75 0 011.063.852l-.708 2.836a.75.75 0 001.063.853l.041-.021M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9-3.75h.008v.008H12V8.25z" />
                        </svg>
                        <p class="leading-relaxed">
                            <strong>Medidas en centímetros (cm):</strong> corresponden a las dimensiones de las prendas. Si estás entre dos tallas o deseas una consulta sobre la confección, escríbenos directamente por WhatsApp.
                        </p>
                    </div>
                </div>

                <!-- Pie del modal -->
                <div class="flex items-center justify-between border-t border-gray-100 bg-white px-4 py-3 sm:px-6">
                    <button
                        type="button"
                        @click="showSizeModal = false"
                        class="rounded-xl px-4 py-2 text-xs font-semibold text-gray-700 hover:bg-gray-100 transition-colors">
                        Cerrar
                    </button>

                    @if ($quotationUrl ?? $informationUrl ?? false)
                        <a
                            href="{{ $quotationUrl ?? $informationUrl }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="inline-flex items-center gap-1.5 rounded-xl bg-[#25D366] hover:bg-[#20ba59] px-4 py-2 text-xs font-bold text-white shadow-sm transition-all hover:scale-[1.02]">
                            <svg class="h-3.5 w-3.5 fill-current" viewBox="0 0 24 24">
                                <path d="M12.04 2C6.58 2 2.13 6.45 2.13 11.91C2.13 13.66 2.59 15.36 3.45 16.86L2.05 22L7.3 20.62C8.75 21.41 10.38 21.83 12.04 21.83C17.5 21.83 21.95 17.38 21.95 11.92C21.95 9.27 20.92 6.78 19.05 4.91C17.18 3.03 14.69 2 12.04 2ZM12.05 3.67C14.25 3.67 16.31 4.53 17.87 6.09C19.42 7.65 20.28 9.72 20.28 11.92C20.28 16.46 16.58 20.15 12.04 20.15C10.56 20.15 9.11 19.76 7.85 19.01L7.55 18.83L4.43 19.65L5.26 16.61L5.06 16.29C4.24 14.99 3.8 13.47 3.8 11.91C3.81 7.37 7.5 3.67 12.05 3.67ZM8.53 7.33C8.37 7.33 8.1 7.39 7.87 7.64C7.65 7.89 7.02 8.48 7.02 9.68C7.02 10.88 7.9 12.03 8.02 12.19C8.14 12.35 9.74 14.84 12.22 15.91C14.28 16.8 14.7 16.62 15.16 16.58C15.62 16.54 16.64 15.97 16.85 15.38C17.06 14.79 17.06 14.28 17 14.18C16.94 14.07 16.78 14.01 16.54 13.89C16.3 13.77 15.11 13.19 14.89 13.1C14.67 13.01 14.51 12.97 14.35 13.22C14.19 13.47 13.73 14.01 13.59 14.17C13.45 14.33 13.31 14.35 13.07 14.23C12.83 14.11 12.05 13.86 11.13 13.04C10.41 12.4 9.92 11.61 9.8 11.41C9.68 11.2 9.79 11.09 9.91 10.97C10.02 10.86 10.15 10.69 10.27 10.55C10.39 10.41 10.43 10.31 10.51 10.15C10.59 9.98 10.55 9.84 10.49 9.72C10.43 9.6 9.96 8.44 9.76 7.96C9.57 7.5 9.38 7.56 9.22 7.55C9.07 7.55 8.91 7.54 8.75 7.54C8.59 7.54 8.37 7.6 8.19 7.8Z"/>
                            </svg>
                            <span>Consultar asesor por WhatsApp</span>
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
