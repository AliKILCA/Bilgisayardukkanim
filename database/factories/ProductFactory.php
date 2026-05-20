<?php

namespace Database\Factories;

use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Product>
 */
class ProductFactory extends Factory
{
    protected $model = Product::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $catalogue = [
            'GPU' => [
                'NVIDIA GeForce RTX 4090',
                'NVIDIA GeForce RTX 4080',
                'NVIDIA GeForce RTX 4070 Ti',
                'AMD Radeon RX 7900 XTX',
                'AMD Radeon RX 7900 XT',
            ],
            'CPU' => [
                'Intel Core i9-14900K',
                'Intel Core i7-14700K',
                'AMD Ryzen 9 7950X',
                'AMD Ryzen 7 7800X3D',
                'AMD Ryzen 5 7600X',
            ],
            'RAM' => [
                'Corsair Vengeance DDR5 32GB 6000MHz',
                'G.Skill Trident Z5 RGB DDR5 32GB 6400MHz',
                'Kingston Fury Beast DDR5 32GB 5600MHz',
                'Crucial Ballistix DDR4 32GB 3600MHz',
                'TeamGroup T-Force Delta RGB DDR5 32GB 6200MHz',
            ],
            'MacBook' => [
                'MacBook Pro 16" M2 Max',
                'MacBook Pro 14" M3',
                'MacBook Air 13" M2',
                'MacBook Pro 13" M2',
                'MacBook Air 15" M3',
            ],
        ];

        $category = $this->faker->randomElement(array_keys($catalogue));
        $name = $this->faker->randomElement($catalogue[$category]);

        $price = match ($category) {
            'GPU' => $this->faker->randomFloat(2, 12000, 52000),
            'CPU' => $this->faker->randomFloat(2, 4800, 26000),
            'RAM' => $this->faker->randomFloat(2, 900, 4500),
            'MacBook' => $this->faker->randomFloat(2, 20000, 62000),
            default => $this->faker->randomFloat(2, 1000, 10000),
        };

        $roll = $this->faker->numberBetween(1, 100);
        $condition = $roll <= 45
            ? 'Sıfır'
            : ($roll <= 85 ? 'Az Kullanılmış' : 'Kusurlu');

        $description = match ($category) {
            'GPU' => "Yüksek performanslı oyun ve içerik üretimi için optimize edilmiş bir {$name}. En zorlu grafik yüklerinde dahi akıcı deneyim sunar.",
            'CPU' => "Üst düzey işlem performansı sunan {$name}. Çoklu görev ve render işlerinde canlı, güvenilir bir seçenek.",
            'RAM' => "Hızlı sistem tepki süresi ve stabil bellek performansı sağlayan {$name}. Oyun, üretkenlik ve profesyonel iş yükleri için ideal.",
            'MacBook' => "Mac ekosistemindeki üstün taşınabilirlik ve performansı temsil eden {$name}. Yaratıcı işler ve mobil çalışma için güçlü bir seçenek.",
            default => "Yüksek kaliteli bir teknoloji ürünü: {$name}.",
        };

        return [
            'name' => $name,
            'slug' => Str::slug($name . ' ' . $this->faker->unique()->numberBetween(100, 999)),
            'description' => $description,
            'price' => $price,
            'stock_amount' => $this->faker->numberBetween(0, 10),
            'category' => $category,
            'condition' => $condition,
        ];
    }
}
