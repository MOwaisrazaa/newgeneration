<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Role;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $targetEmail = 'admin@bawanytraders.pk';
        $targetPassword = 'bawanyAdmin@123!';

        // Safe upsert based on target email
        $user = User::updateOrCreate(
            ['email' => $targetEmail],
            [
                'name' => 'Bawany Admin',
                'password' => Hash::make($targetPassword),
                'email_verified_at' => now(),
                'phone_verified_at' => now(),
                'phone' => '0314-0270274',
                'location' => 'Karachi, Pakistan',
                'about' => 'Bawany Traders Official Administrator',
            ]
        );

        // Ensure Admin roles exist
        $superAdminRole = Role::firstOrCreate(['name' => 'Super Admin']);
        $adminRole = Role::firstOrCreate(['name' => 'Admin']);

        // Attach roles using pivot table role_user
        $user->roles()->syncWithoutDetaching([$superAdminRole->id, $adminRole->id]);

        if ($this->command) {
            $this->command->info("Admin user {$targetEmail} successfully created/updated and assigned Super Admin & Admin roles.");
        }
    }
}
