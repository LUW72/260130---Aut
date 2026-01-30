<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class UserTest extends TestCase
{
    /**
     * A basic feature test example.
     */
    public function test_users(): void
    {
        $response = $this->withoutMiddleware()->get('/api/users');

        $response->assertStatus(200);
    }


    public function test_users_auth(): void
    {
        //$this->withoutExceptionHandling(); 
        // create rögzíti az adatbázisban a felh-t
        $admin = User::factory()->create([
            'role' => 0,
        ]);
        $response = $this->actingAs($admin)->get('/api/users/');
        $response->assertStatus(200);
    }

    public function test_one_users_auth(): void
    {
        //$this->withoutExceptionHandling(); 
        // create rögzíti az adatbázisban a felh-t
        $admin = User::factory()->create([
            'role' => 0,
        ]);
        $response = $this->actingAs($admin)->get('/api/users/' . $admin->id);
        $response->assertStatus(200);
    }

    public function test_one_user_profile(): void
    {
        //$this->withoutExceptionHandling(); 
        // create rögzíti az adatbázisban a felh-t
        $user = User::factory()->create([
            'role' => 1,
        ]);
        $response = $this->withoutMiddleware()->actingAs($user)->get('/api/profile/');
        $response->assertStatus(200);
    }    
}
