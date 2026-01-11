<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class CreateSuperAdmin extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'hrm:create-super-admin {--email=} {--password=} {--name=}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create a super admin user for the HRM system';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $email = $this->option('email') ?: $this->ask('Super Admin Email');
        $name = $this->option('name') ?: $this->ask('Super Admin Name', 'Super Admin');
        $password = $this->option('password') ?: $this->secret('Super Admin Password');
        
        if (empty($email) || empty($password)) {
            $this->error('Email and password are required!');
            return 1;
        }
        
        // Validate email
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->error('Please provide a valid email address!');
            return 1;
        }
        
        // Check if user already exists
        if (\App\Models\User::where('email', $email)->exists()) {
            $this->error('A user with this email already exists!');
            return 1;
        }
        
        // Create super admin user
        $user = \App\Models\User::create([
            'first_name' => explode(' ', $name)[0],
            'last_name' => explode(' ', $name, 2)[1] ?? '',
            'email' => $email,
            'password' => bcrypt($password),
            'role' => 'admin',
            'is_active' => true,
            'must_change_password' => true,
            'password_changed_at' => now(),
        ]);
        
        // Assign admin role if using Spatie permissions
        try {
            $adminRole = \Spatie\Permission\Models\Role::firstOrCreate(['name' => 'admin']);
            $user->assignRole($adminRole);
        } catch (\Exception $e) {
            // Role system not set up yet, that's OK
        }
        
        $this->info('Super Admin created successfully!');
        $this->line('Email: ' . $email);
        $this->line('Role: admin');
        $this->warn('Please change the password on first login for security.');
        
        return 0;
    }
}
