<?php

namespace Database\Seeders;

use App\Models\Setting;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     * Clean slate: Removes all default products, categories, brands, collections, coupons, reviews, orders, and users,
     * leaving only 1 protected Super Admin user.
     */
    public function run(): void
    {
        Schema::disableForeignKeyConstraints();

        // 1. Remove all default products, categories, brands, collections, coupons, reviews, orders, and child records
        DB::table('order_items')->truncate();
        DB::table('payments')->truncate();
        DB::table('orders')->truncate();
        DB::table('reviews')->truncate();
        DB::table('wishlists')->truncate();
        DB::table('product_variants')->truncate();
        DB::table('products')->truncate();
        DB::table('collections')->truncate();
        DB::table('categories')->truncate();
        DB::table('brands')->truncate();
        DB::table('coupons')->truncate();
        DB::table('user_addresses')->truncate();

        // Remove all users
        DB::table('users')->truncate();

        Schema::enableForeignKeyConstraints();

        // 2. Create only 1 User for Super Admin (protected and cannot be deleted)
        User::create([
            'id' => 1,
            'name' => 'Super Admin',
            'email' => 'admin@aura-parfume.com',
            'phone' => '+33 1 42 68 00 01',
            'password' => Hash::make('@aura44'),
            'role' => 'super_admin',
            'tier' => 'Super Admin',
            'preferred_family' => 'Woody Oriental',
            'total_spent' => 0.00,
            'status' => 'active',
        ]);

        // 3. Ensure initial system settings
        $settings = [
            'store_name' => ['value' => 'AURA Haute Parfumerie Paris', 'type' => 'string', 'group' => 'general'],
            'support_email' => ['value' => 'concierge@aura-parfum.com', 'type' => 'string', 'group' => 'general'],
            'phone' => ['value' => '+33 1 42 68 00 00', 'type' => 'string', 'group' => 'general'],
            'flagship_address' => ['value' => '18 Place Vendôme, 75001 Paris, France', 'type' => 'string', 'group' => 'general'],
            'base_currency' => ['value' => 'USD ($)', 'type' => 'string', 'group' => 'localization'],
            'free_shipping_threshold' => ['value' => '150.00', 'type' => 'float', 'group' => 'shipping'],
            'complimentary_samples_count' => ['value' => '2', 'type' => 'integer', 'group' => 'orders'],
            'default_tax_rate' => ['value' => '0.00', 'type' => 'float', 'group' => 'tax'],
            'maintenance_mode' => ['value' => '0', 'type' => 'boolean', 'group' => 'system'],
            'enable_reviews' => ['value' => '1', 'type' => 'boolean', 'group' => 'features'],
        ];

        foreach ($settings as $key => $conf) {
            Setting::firstOrCreate(
                ['key' => $key],
                [
                    'value' => $conf['value'],
                    'type' => $conf['type'],
                    'group' => $conf['group'],
                ]
            );
        }
    }
}
