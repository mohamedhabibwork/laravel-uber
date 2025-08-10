<?php

namespace Database\Seeders;

use App\Models\ServiceType;
use Illuminate\Database\Seeder;

class ServiceTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $serviceTypes = [
            [
                'name' => 'Standard',
                'description' => 'Standard ride service with comfortable vehicles',
                'icon' => 'heroicon-o-truck',
                'color' => '#3B82F6',
                'price_per_km' => 2.50,
                'waiting_time_free_minutes' => 5,
                'waiting_time_price_per_minute' => 0.50,
                'cancellation_fee' => 5.00,
                'is_active' => true,
                'sort_order' => 1,
            ],
            [
                'name' => 'Premium',
                'description' => 'Premium ride service with luxury vehicles',
                'icon' => 'heroicon-o-star',
                'color' => '#F59E0B',
                'price_per_km' => 4.00,
                'waiting_time_free_minutes' => 10,
                'waiting_time_price_per_minute' => 0.75,
                'cancellation_fee' => 8.00,
                'is_active' => true,
                'sort_order' => 2,
            ],
            [
                'name' => 'Economy',
                'description' => 'Budget-friendly ride service',
                'icon' => 'heroicon-o-currency-dollar',
                'color' => '#10B981',
                'price_per_km' => 1.80,
                'waiting_time_free_minutes' => 3,
                'waiting_time_price_per_minute' => 0.30,
                'cancellation_fee' => 3.00,
                'is_active' => true,
                'sort_order' => 3,
            ],
            [
                'name' => 'XL',
                'description' => 'Extra large vehicles for groups',
                'icon' => 'heroicon-o-users',
                'color' => '#8B5CF6',
                'price_per_km' => 3.50,
                'waiting_time_free_minutes' => 7,
                'waiting_time_price_per_minute' => 0.60,
                'cancellation_fee' => 6.00,
                'is_active' => true,
                'sort_order' => 4,
            ],
            [
                'name' => 'Express',
                'description' => 'Fast service with priority booking',
                'icon' => 'heroicon-o-bolt',
                'color' => '#EF4444',
                'price_per_km' => 3.20,
                'waiting_time_free_minutes' => 2,
                'waiting_time_price_per_minute' => 1.00,
                'cancellation_fee' => 7.00,
                'is_active' => true,
                'sort_order' => 5,
            ],
        ];

        foreach ($serviceTypes as $serviceType) {
            ServiceType::updateOrCreate(
                ['name' => $serviceType['name']],
                $serviceType
            );
        }
    }
}
