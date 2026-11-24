<?php

namespace App\View\Components;

use App\Models\StoreSetting;
use Illuminate\View\Component;
use Illuminate\View\View;

class StoreLocation extends Component
{
    public string $businessName;

    public string $city;

    public ?string $address;

    public string $mapsUrl;

    public string $embedUrl;

    public ?string $whatsappUrl;

    public function __construct()
    {
        $settings = StoreSetting::query()->where('key', 'main')->first();
        $this->businessName = $settings?->business_name ?: 'VK Uniformes';
        $this->city = $settings?->city ?: 'Ibarra, Ecuador';
        $this->address = $settings?->address ?: 'Ibarra, Imbabura, Ecuador';

        $site = $settings?->storefront ?? [];
        $this->mapsUrl = $site['google_maps_url'] ?? 'https://maps.app.goo.gl/QpqmzjqbbVTGs7bp7';
        $this->embedUrl = $site['google_maps_embed'] ?? 'https://www.google.com/maps/embed?pb=!1m17!1m12!1m3!1d4291.052088926677!2d-78.12069439999999!3d0.35125000000000006!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m2!1m1!2zMMKwMjEnMDQuNSJOIDc4wrAwNycxNC41Ilc!5e1!3m2!1ses!2sec!4v1795542439178!5m2!1ses!2sec';

        $phone = trim((string) ($settings?->whatsapp_number ?? ''));
        $this->whatsappUrl = null;

        if (preg_match('/^[1-9][0-9]{7,14}$/', $phone)) {
            $message = "Hola {$this->businessName}, deseo conocer la ubicación de su local y horarios de atención.";
            $this->whatsappUrl = 'https://wa.me/'.$phone.'?text='.rawurlencode($message);
        }
    }

    public function render(): View
    {
        return view('components.store-location');
    }
}
