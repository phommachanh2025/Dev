<?php

namespace Tests\Feature;

use App\Models\Benefit;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BenefitControllerTest extends TestCase
{
    use RefreshDatabase;

    protected $user;

    protected function setUp(): void
    {
        parent::setUp();
        
        $this->user = User::factory()->create();
        $this->user->assignRole('admin');
    }

    public function test_can_view_benefits_list()
    {
        $this->actingAs($this->user)
            ->get(route('benefits.index'))
            ->assertStatus(200)
            ->assertViewIs('benefits.index');
    }

    public function test_can_create_benefit()
    {
        $data = [
            'name' => 'New Benefit',
            'type' => 'fixed',
            'amount' => 500,
            'frequency' => 'monthly',
            'effective_from' => now()->format('Y-m-d'),
            'is_mandatory' => 1,
        ];

        $this->actingAs($this->user)
            ->post(route('benefits.store'), $data)
            ->assertRedirect(route('benefits.show', 1));

        $this->assertDatabaseHas('benefits', [
            'name' => 'New Benefit',
            'amount' => 500,
        ]);
    }

    public function test_can_update_benefit()
    {
        $benefit = Benefit::factory()->create();

        $data = [
            'name' => 'Updated Benefit',
            'type' => 'percentage',
            'amount' => 750,
            'frequency' => 'yearly',
            'effective_from' => now()->format('Y-m-d'),
        ];

        $this->actingAs($this->user)
            ->put(route('benefits.update', $benefit), $data)
            ->assertRedirect(route('benefits.show', $benefit));

        $this->assertEquals('Updated Benefit', $benefit->fresh()->name);
        $this->assertEquals(750, $benefit->fresh()->amount);
    }

    public function test_can_delete_benefit()
    {
        $benefit = Benefit::factory()->create();

        $this->actingAs($this->user)
            ->delete(route('benefits.destroy', $benefit))
            ->assertRedirect(route('benefits.index'));

        $this->assertDatabaseMissing('benefits', ['id' => $benefit->id]);
    }

    public function test_validation_fails_without_required_fields()
    {
        $data = [
            'name' => 'Invalid Benefit',
            // Missing type, amount, frequency, effective_from
        ];

        $this->actingAs($this->user)
            ->post(route('benefits.store'), $data)
            ->assertSessionHasErrors(['type', 'amount', 'frequency', 'effective_from']);
    }
}
