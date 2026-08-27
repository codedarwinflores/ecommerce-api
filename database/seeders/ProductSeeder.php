<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            ['name' => 'Teclado mecánico RGB', 'description' => 'Teclado mecánico con switches rojos y retroiluminación RGB.', 'price' => 45.99, 'stock' => 80, 'sku' => 'TEC-RGB-001'],
            ['name' => 'Mouse inalámbrico', 'description' => 'Mouse ergonómico inalámbrico con sensor de alta precisión.', 'price' => 19.99, 'stock' => 150, 'sku' => 'MOU-WL-002'],
            ['name' => 'Audífonos Bluetooth', 'description' => 'Audífonos inalámbricos con cancelación de ruido activa.', 'price' => 59.99, 'stock' => 60, 'sku' => 'AUD-BT-003'],
            ['name' => 'Monitor 27" 144Hz', 'description' => 'Monitor gamer Full HD de 27 pulgadas con 144Hz de refresco.', 'price' => 219.00, 'stock' => 25, 'sku' => 'MON-27-004'],
            ['name' => 'Webcam Full HD', 'description' => 'Cámara web 1080p con micrófono integrado, ideal para streaming.', 'price' => 34.50, 'stock' => 100, 'sku' => 'WEB-FHD-005'],
            ['name' => 'Silla ergonómica', 'description' => 'Silla de oficina ergonómica con soporte lumbar ajustable.', 'price' => 189.99, 'stock' => 15, 'sku' => 'SIL-ERG-006'],
            ['name' => 'Disco SSD 1TB', 'description' => 'Unidad de estado sólido NVMe de 1TB, alta velocidad de lectura/escritura.', 'price' => 79.99, 'stock' => 70, 'sku' => 'SSD-1TB-007'],
            ['name' => 'Router WiFi 6', 'description' => 'Router de doble banda con soporte WiFi 6 y 4 antenas.', 'price' => 99.90, 'stock' => 40, 'sku' => 'ROU-WF6-008'],
            ['name' => 'Cargador USB-C 65W', 'description' => 'Cargador rápido GaN de 65W compatible con laptops y celulares.', 'price' => 29.99, 'stock' => 120, 'sku' => 'CAR-65W-009'],
            ['name' => 'Mochila para laptop', 'description' => 'Mochila resistente al agua con compartimento acolchado para laptop 15.6".', 'price' => 39.99, 'stock' => 90, 'sku' => 'MOC-LAP-010'],
        ];

        foreach ($products as $product) {
            Product::updateOrCreate(
                ['sku' => $product['sku']],
                $product + ['is_active' => true]
            );
        }

        // Productos adicionales generados aleatoriamente para pruebas de paginación/búsqueda.
        Product::factory()->count(15)->create();
    }
}
