<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Role;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        $roles = [
            ['name' => 'Super Admin', 'slug' => 'super_admin'],
            ['name' => 'Admin', 'slug' => 'admin'],
            ['name' => 'Seller', 'slug' => 'seller'],
            ['name' => 'Wholesaler', 'slug' => 'wholesaler'],
            ['name' => 'Customer', 'slug' => 'customer'],
            ['name' => 'Affiliate', 'slug' => 'affiliate'],
            ['name' => 'Influencer', 'slug' => 'influencer'],
            ['name' => 'Delivery Partner', 'slug' => 'delivery'],
        ];

        foreach ($roles as $role) {
            Role::create($role);
        }
    }
}