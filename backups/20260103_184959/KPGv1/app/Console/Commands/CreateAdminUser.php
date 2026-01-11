<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class CreateAdminUser extends Command
{
    protected $signature = 'user:create-admin';
    protected $description = 'Create admin user';

    public function handle()
    {
        $this->info('Creating admin user...');
        
        // Delete existing admin if exists
        User::where('email', 'admin@laodevtech.com')->delete();
        
        // Create new admin user
        $user = User::create([
            'first_name' => 'Admin',
            'last_name' => 'User',
            'email' => 'admin@laodevtech.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'employee_id' => 'EMP001',
            'is_active' => true,
            'commission_rate' => 0.00,
            'hire_date' => now(),
        ]);
        
        $this->info('Admin user created successfully!');
        $this->info('Email: admin@laodevtech.com');
        $this->info('Password: password');
        $this->info('Total users: ' . User::count());
        
        return 0;
    }
}