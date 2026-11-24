<div>
    <footer class="vk-footer">
        @if ($site['announcement'] ?? '')<div class="vk-footer-announcement">{{ $site['announcement'] }}</div>@endif
        <div class="vk-footer-grid">
            <div><h2>Cerca de ti</h2><p>{{ $site['footer_text'] ?? 'Uniformes profesionales para acompañarte cada día.' }}</p>@if ($city)<p>{{ $city }}</p>@endif @if ($address)<p class="whitespace-pre-line">{{ $address }}</p>@endif</div>
            <div><h2>Nuestras colecciones</h2><nav aria-label="Colecciones del pie">@foreach ($categories as $category)<a href="{{ route('store.category', $category->slug) }}">{{ $category->name }}</a>@endforeach<a href="{{ route('store.catalog') }}">Catálogo completo</a></nav></div>
            <div><h2>Servicio al cliente</h2><nav aria-label="Atención al cliente">@if ($whatsappUrl)<a href="{{ $whatsappUrl }}" target="_blank" rel="noopener noreferrer">Cotiza por WhatsApp ↗</a>@endif @if ($contactEmail)<a href="mailto:{{ $contactEmail }}">{{ $contactEmail }}</a>@endif @foreach (['privacy' => 'Política de privacidad', 'terms' => 'Términos y condiciones'] as $key => $label)@if ($site[$key] ?? '')<a href="{{ $site[$key] }}" target="_blank" rel="noopener noreferrer">{{ $label }}</a>@endif @endforeach</nav></div>
            <div><h2>Conéctate con nosotros</h2><div class="vk-socials">@foreach (['instagram' => 'Instagram', 'facebook' => 'Facebook'] as $key => $label)@if ($site[$key] ?? '')<a href="{{ $site[$key] }}" target="_blank" rel="noopener noreferrer">{{ $label }} ↗</a>@endif @endforeach</div>@if ($site['hours'] ?? '')<h3>Horario de atención</h3><p class="whitespace-pre-line">{{ $site['hours'] }}</p>@endif<img src="{{ asset($site['logo'] ?? 'images/logo-vk.png') }}" alt="{{ $businessName }}" width="170" height="70" loading="lazy" class="vk-footer-logo"></div>
        </div>
        <div class="vk-footer-bottom">© {{ now()->year }} {{ $businessName }}. Todos los derechos reservados.</div>
    </footer>
    @if ($whatsappUrl)
        <a class="vk-whatsapp-float" href="{{ $whatsappUrl }}" target="_blank" rel="noopener noreferrer" aria-label="Consultar con {{ $businessName }} por WhatsApp">
            <svg class="vk-whatsapp-svg" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" width="24" height="24" aria-hidden="true">
                <path d="M12.04 2C6.58 2 2.13 6.45 2.13 11.91C2.13 13.66 2.59 15.36 3.45 16.86L2.05 22L7.3 20.62C8.75 21.41 10.38 21.83 12.04 21.83C17.5 21.83 21.95 17.38 21.95 11.92C21.95 9.27 20.92 6.78 19.05 4.91C17.18 3.03 14.69 2 12.04 2ZM12.05 3.67C14.25 3.67 16.31 4.53 17.87 6.09C19.42 7.65 20.28 9.72 20.28 11.92C20.28 16.46 16.58 20.15 12.04 20.15C10.56 20.15 9.11 19.76 7.85 19.01L7.55 18.83L4.43 19.65L5.26 16.61L5.06 16.29C4.24 14.99 3.8 13.47 3.8 11.91C3.81 7.37 7.5 3.67 12.05 3.67ZM8.53 7.33C8.37 7.33 8.1 7.39 7.87 7.64C7.65 7.89 7.02 8.48 7.02 9.68C7.02 10.88 7.9 12.03 8.02 12.19C8.14 12.35 9.74 14.84 12.22 15.91C14.28 16.8 14.7 16.62 15.16 16.58C15.62 16.54 16.64 15.97 16.85 15.38C17.06 14.79 17.06 14.28 17 14.18C16.94 14.07 16.78 14.01 16.54 13.89C16.3 13.77 15.11 13.19 14.89 13.1C14.67 13.01 14.51 12.97 14.35 13.22C14.19 13.47 13.73 14.01 13.59 14.17C13.45 14.33 13.31 14.35 13.07 14.23C12.83 14.11 12.05 13.86 11.13 13.04C10.41 12.4 9.92 11.61 9.8 11.41C9.68 11.2 9.79 11.09 9.91 10.97C10.02 10.86 10.15 10.69 10.27 10.55C10.39 10.41 10.43 10.31 10.51 10.15C10.59 9.98 10.55 9.84 10.49 9.72C10.43 9.6 9.96 8.44 9.76 7.96C9.57 7.5 9.38 7.56 9.22 7.55C9.07 7.55 8.91 7.54 8.75 7.54C8.59 7.54 8.37 7.6 8.19 7.8Z" />
            </svg>
            <span class="vk-whatsapp-label">WhatsApp</span>
        </a>
    @endif
</div>
