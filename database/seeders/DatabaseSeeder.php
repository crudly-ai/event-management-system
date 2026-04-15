<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            PermissionSeeder::class,
            RoleSeeder::class,
            AdminUserSeeder::class,
            DefaultMediaSeeder::class,
            SystemSettingsTableSeeder::class,
            
                    EventCategorySeeder::class,
                    EventSeeder::class,
                    AttendeeSeeder::class,
                    TicketSeeder::class,
                    RegistrationSeeder::class,
                    PaymentSeeder::class,
        ]);
    }
}
