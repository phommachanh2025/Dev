<?php

namespace Tests\Unit\Models;

use App\Models\User;
use App\Models\Employee;
use Tests\TestCase;
use Illuminate\Support\Facades\Hash;

class UserTest extends TestCase
{
    public function test_user_can_be_created()
    {
        $user = User::factory()->create([
            'first_name' => 'John',
            'last_name' => 'Doe',
            'email' => 'john@example.com'
        ]);

        $this->assertDatabaseHas('users', [
            'email' => 'john@example.com'
        ]);

        $this->assertEquals('John Doe', $user->full_name);
    }

    public function test_user_password_is_hashed()
    {
        $user = User::factory()->create([
            'password' => 'password123'
        ]);

        $this->assertTrue(Hash::check('password123', $user->password));
    }

    public function test_user_role_methods()
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $employee = User::factory()->create(['role' => 'employee']);

        $this->assertTrue($admin->isAdmin());
        $this->assertFalse($employee->isAdmin());
        
        $this->assertTrue($admin->canManage());
        $this->assertFalse($employee->canManage());
    }

    public function test_user_needs_password_change()
    {
        $user = User::factory()->create([
            'must_change_password' => true
        ]);

        $this->assertTrue($user->needsPasswordChange());

        $oldUser = User::factory()->create([
            'password_changed_at' => now()->subDays(100)
        ]);

        $this->assertTrue($oldUser->needsPasswordChange());
    }

    public function test_user_account_locking()
    {
        $user = User::factory()->create();

        $this->assertFalse($user->isLocked());

        // Simulate failed login attempts
        for ($i = 0; $i < 5; $i++) {
            $user->incrementFailedAttempts();
        }

        $user->refresh();
        $this->assertTrue($user->isLocked());

        // Clear attempts
        $user->clearFailedAttempts();
        $user->refresh();
        
        $this->assertFalse($user->isLocked());
        $this->assertEquals(0, $user->failed_login_attempts);
    }

    public function test_user_has_employee_relationship()
    {
        $user = User::factory()->create();
        $employee = Employee::factory()->create(['user_id' => $user->id]);

        $this->assertInstanceOf(Employee::class, $user->employee);
        $this->assertEquals($employee->id, $user->employee->id);
    }
}