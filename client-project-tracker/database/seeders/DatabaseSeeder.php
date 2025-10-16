<?php

namespace Database\Seeders;

use App\Models\Client;
use App\Models\Project;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $admin = User::firstOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Admin User',
                'password' => Hash::make('password'),
                'role' => 'admin',
            ]
        );

        $employee = User::firstOrCreate(
            ['email' => 'employee@example.com'],
            [
                'name' => 'Employee User',
                'password' => Hash::make('password'),
                'role' => 'employee',
            ]
        );

        $clientA = Client::firstOrCreate(['email' => 'acme@example.com'], [
            'name' => 'Acme Corp',
            'phone' => '1234567890',
            'address' => '123 Main St',
        ]);

        $clientB = Client::firstOrCreate(['email' => 'globex@example.com'], [
            'name' => 'Globex Inc',
            'phone' => '5558882222',
            'address' => '456 Second St',
        ]);

        Project::firstOrCreate([
            'title' => 'Website Redesign',
        ], [
            'client_id' => $clientA->id,
            'assigned_to' => $employee->id,
            'description' => 'Revamp marketing site',
            'status' => 'in_progress',
            'deadline' => now()->addDays(30),
        ]);

        Project::firstOrCreate([
            'title' => 'Mobile App',
        ], [
            'client_id' => $clientB->id,
            'assigned_to' => null,
            'description' => 'Prototype mobile app',
            'status' => 'pending',
            'deadline' => now()->addDays(60),
        ]);
    }
}
