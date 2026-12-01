<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        if (! User::where('email', 'admin@agranigems.com')->exists()) {
            $admin = new User;
            $admin->name = 'Store Admin';
            $admin->email = 'admin@agranigems.com';
            $admin->password = Hash::make('Admin@12345');
            $admin->is_admin = true;
            $admin->save();
        }
    }
}
