<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class CheckUsers extends Command
{
    protected $signature = 'user:check';
    protected $description = 'Check users in database';

    public function handle()
    {
        $this->info('Checking users...');
        
        $users = User::all();
        $this->info('Total users: ' . $users->count());
        
        foreach ($users as $user) {
            $this->info("ID: {$user->id}, Email: {$user->email}, Role: {$user->role}, Active: " . ($user->is_active ? 'Yes' : 'No'));
        }
        
        // Test password
        $adminUser = User::where('email', 'admin@laodevtech.com')->first();
        if ($adminUser) {
            $passwordCheck = Hash::check('password', $adminUser->password);
            $this->info('Password check: ' . ($passwordCheck ? 'PASS' : 'FAIL'));
        }
        
        return 0;
    }
}