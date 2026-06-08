<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Car;
use App\Models\CarImage;
use App\Models\Brand;
use App\Models\CarModel;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CarImageReorderTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        // Run the migrations including seeders if needed for roles
        $this->artisan('migrate');
    }

    public function test_admin_can_reorder_car_images(): void
    {
    /** @var User $admin */
    $admin = User::factory()->create(['role' => 'admin']);
    $car = $this->makeCar();
    $img1 = CarImage::create(['car_id' => $car->id, 'path' => 'cars/test1.jpg', 'is_primary' => false, 'sort_order' => 0]);
    $img2 = CarImage::create(['car_id' => $car->id, 'path' => 'cars/test2.jpg', 'is_primary' => false, 'sort_order' => 1]);
    $img3 = CarImage::create(['car_id' => $car->id, 'path' => 'cars/test3.jpg', 'is_primary' => false, 'sort_order' => 2]);

        $payload = ['order' => [$img3->id, $img1->id, $img2->id]];

        $this->actingAs($admin)
            ->postJson(route('admin.cars.images.reorder', $car), $payload)
            ->assertOk()
            ->assertJson(['message' => 'Order updated']);

        $this->assertDatabaseHas('car_images', [ 'id' => $img3->id, 'sort_order' => 0 ]);
        $this->assertDatabaseHas('car_images', [ 'id' => $img1->id, 'sort_order' => 1 ]);
        $this->assertDatabaseHas('car_images', [ 'id' => $img2->id, 'sort_order' => 2 ]);
    }

    public function test_reorder_rejects_foreign_image_ids(): void
    {
    /** @var User $admin */
    $admin = User::factory()->create(['role' => 'admin']);
        $car1 = $this->makeCar();
        $car2 = $this->makeCar();
        $img1 = CarImage::create(['car_id' => $car1->id, 'path' => 'cars/testa.jpg', 'is_primary' => false, 'sort_order' => 0]);
        $img2 = CarImage::create(['car_id' => $car1->id, 'path' => 'cars/testb.jpg', 'is_primary' => false, 'sort_order' => 1]);
        $foreign = CarImage::create(['car_id' => $car2->id, 'path' => 'cars/foreign.jpg', 'is_primary' => false, 'sort_order' => 0]);

        $payload = ['order' => [$img1->id, $foreign->id, $img2->id]];

        $this->actingAs($admin)
            ->postJson(route('admin.cars.images.reorder', $car1), $payload)
            ->assertStatus(422);
    }
    private function makeCar(): Car
    {
        $brand = Brand::create(['name' => 'Brand '.uniqid()]);
        $model = CarModel::create(['brand_id' => $brand->id, 'name' => 'Model '.uniqid()]);
        return Car::create([
            'car_model_id' => $model->id,
            'trim' => 'Base',
            'year' => 2024,
            'mileage' => 1000,
            'fuel_type' => 'Petrol',
            'transmission' => 'Automatic',
            'color' => 'Black',
            'price' => 10000,
            'condition' => 'used',
            'status' => 'available'
        ]);
    }
}
