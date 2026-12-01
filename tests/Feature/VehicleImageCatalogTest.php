<?php

namespace Tests\Feature;

use App\Services\VehicleImageCatalog;
use Tests\TestCase;

class VehicleImageCatalogTest extends TestCase
{
    public function test_reservation_vehicle_labels_match_catalog_images_with_known_suffixes(): void
    {
        $images = app(VehicleImageCatalog::class);

        $this->assertSame('images/vehicles/20-tesla-model-y-2025.webp', $images->find(null, 'Tesla Model Y', null, 2025)['path']);
        $this->assertSame('images/vehicles/09-ford-f-150-2025.webp', $images->find(null, 'Ford F-150 XLT', null, 2024)['path']);
        $this->assertNull($images->find(null, 'Honda Civic SE', null, 2024));
        $this->assertNull($images->find(null, 'Unknown Vehicle', null, 2025));
        $this->assertSame('images/vehicles/toyota-rav4-hybrid-2025.webp', $images->find(2, 'Toyota RAV4 Hybrid', 'Hybrid SUV', 2025)['path']);
        $this->assertSame('images/vehicles/subaru-outback-2024.webp', $images->find(null, 'Subaru Outback', null, 2024)['path']);
        $this->assertSame('images/vehicles/hyundai-ioniq-5-2025.webp', $images->find(null, 'Hyundai IONIQ 5', null, 2025)['path']);
        $this->assertNull($images->find(2, 'Ford Explorer', null, 2024));
    }
}
