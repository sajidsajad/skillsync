<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Project;
use App\Models\Wallet;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // --- TENANT 1: CLIENT A ---
        $clientA = User::create([
            'name' => 'Sajid Client A',
            'email' => 'clienta@test.com',
            'password' => Hash::make('password'),
            'role' => 'client',
        ]);
        // Client A apna khud ka owner hai
        $clientA->update(['tenant_id' => $clientA->id]);

        // Client A ka Project
        Project::create([
            'tenant_id' => $clientA->id,
            'client_id' => $clientA->id,
            'title' => 'Project from Client A',
            'description' => 'This project should only be visible to Client A.',
            'budget' => 1500,
            'status' => 'open'
        ]);

        // Client A ka Wallet
        Wallet::create([
            'tenant_id' => $clientA->id,
            'user_id' => $clientA->id,
            'balance' => 1000,
        ]);


        // --- TENANT 2: CLIENT B ---
        $clientB = User::create([
            'name' => 'Saqib Client B',
            'email' => 'clientb@test.com',
            'password' => Hash::make('password'),
            'role' => 'client',
        ]);
        // Client B apna khud ka owner hai
        $clientB->update(['tenant_id' => $clientB->id]);

        // Client B ka Project
        Project::create([
            'tenant_id' => $clientB->id,
            'client_id' => $clientB->id,
            'title' => 'Secret Project of Client B',
            'description' => 'This belongs to Client B. Client A should NOT see this.',
            'budget' => 3000,
            'status' => 'open'
        ]);

        // Client B ka Wallet
        Wallet::create([
            'tenant_id' => $clientB->id,
            'user_id' => $clientB->id,
            'balance' => 2500,
        ]);
    }
}