<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UserRoleTest extends TestCase
{
    use RefreshDatabase;

    public function test_new_users_default_to_user_role(): void
    {
        $user = User::factory()->create();

        $this->assertSame('user', $user->role);
    }
}
