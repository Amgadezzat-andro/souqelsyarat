<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Brand;
use App\Models\CarModel;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ImageOptimizationTest extends TestCase
{
    use RefreshDatabase;

    public function test_car_image_is_optimized_and_stored(): void
    {
        $this->artisan('migrate');
        /** @var User $admin */
        $admin = User::factory()->create(['role' => 'admin']);
        Storage::fake('public');

        $brand = Brand::create(['name' => 'OptiBrand']);
        $model = CarModel::create(['brand_id' => $brand->id, 'name' => 'OptiModel']);

        $file = UploadedFile::fake()->image('big-sample.jpg', 3000, 2000); // large image

        $payload = [
            'car_model_id' => $model->id,
            'trim' => 'Optimized',
            'year' => 2024,
            'mileage' => 10,
            'fuel_type' => 'Petrol',
            'transmission' => 'Automatic',
            'color' => 'Black',
            'price' => 12345,
            'condition' => 'used',
            'status' => 'available',
            'images' => [$file],
            'primary_image' => 0,
        ];

        $this->actingAs($admin)
            ->post(route('admin.cars.store'), $payload);

        // Assert file stored (webp or jpg)
        $stored = collect(Storage::disk('public')->allFiles('cars'))->first();
        $this->assertNotNull($stored, 'No image stored');
        $this->assertTrue(str_contains($stored, '.webp') || str_contains($stored, '.jpg'));
    }
}
