<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Auth;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        Auth::loginUsingId(1);

        $this->call([
            StatusSeeder::class,
            ExpenseCategorySeeder::class,
            UnitSeeder::class,
            CurrencySeeder::class,
            BusinessSettingSeeder::class,
            RoleSeeder::class,
            PermissionSeeder::class,
            RolePermissionSeeder::class,
            UserSeeder::class,
            EventCategorySeeder::class,
            ReviewSeeder::class,
            PaymentMethodSeeder::class,
            InventoryCategorySeeder::class,
            InventoryItemSeeder::class,
            DesignationSeeder::class,
            WebsiteContentSeeder::class,
        ]);
    }
}
