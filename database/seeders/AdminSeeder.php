<?php

namespace Database\Seeders;

use App\Models\Business;
use App\Models\Currency;
use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use App\Models\Wallet;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Artisan;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Artisan::call('permissions:generate');

        $adminRole = Role::firstOrCreate(['name' => 'Admin','power_level'=>1]);
        $adminRole->permissions()->sync(
            Permission::pluck('id')
        );

        $currencies = [
            ['key' => 'Sri Lankan Rupee', 'value' => 'LKR']
        ];

        foreach ($currencies as $currency) {
            Currency::firstOrCreate($currency);
        }

        $business = Business::create();

        $wallet = Wallet::create([
            'currency_id' => Currency::first()->id,
            'business_id' => $business->id
        ]);

        User::create([
            'business_id' => $business->id,
            'name'=> 'admin',
            'email' => 'admin@traveldata.lk',
            'phone' => '0123456789',
            'role_id' => $adminRole->id,
            'password' => bcrypt('Abc123#$%Bumblebee'),
            'email_verified_at' => now(),
        ]);
    }
}
