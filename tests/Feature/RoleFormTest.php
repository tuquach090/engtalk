<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RoleFormTest extends TestCase
{
    use RefreshDatabase;

    public function test_validation_failure_preserves_permission_ids_old_input()
    {
        $admin = User::factory()->create();

        $response = $this->actingAs($admin, 'admin')->post(route('admin.roles.store'), [
            // leave name empty to trigger validation error
            'name' => '',
            'desc' => '',
            'permission_ids' => [1, 2, 3],
        ]);

        $response->assertSessionHasErrors(['name', 'desc']);

        $this->assertEquals([1,2,3], session('_old_input.permission_ids'));
    }
}
