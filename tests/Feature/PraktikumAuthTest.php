<?php

namespace Tests\Feature;

use App\Models\Post;
use App\Models\Role;
use App\Models\User;
use Database\Seeders\PraktikumAuthSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PraktikumAuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_can_log_in_and_out(): void
    {
        $this->seed(PraktikumAuthSeeder::class);
        $dashboard = route('praktikum.auth.dashboard');

        $this->get($dashboard)->assertRedirect(route('login'));
        $this->getJson($dashboard)->assertUnauthorized();
        $this->get(route('login'))->assertOk();
        $this->from(route('login'))->post(route('login.store'), [
            'email' => 'staff@example.test',
            'password' => 'invalid',
        ])->assertSessionHasErrors('email');
        $this->assertGuest();
        $this->post(route('login.store'), [
            'email' => 'staff@example.test',
            'password' => 'password',
            'remember' => '1',
        ])->assertRedirect($dashboard);
        $this->get($dashboard)->assertOk()->assertSee('Dashboard Staff');
        $this->get(route('login'))->assertRedirect($dashboard);
        $this->post(route('logout'))->assertRedirect(route('login'));
        $this->assertGuest();
    }

    public function test_role_permission_and_ownership_are_enforced_on_routes(): void
    {
        $this->seed(PraktikumAuthSeeder::class);
        $admin = User::where('role', 'admin')->firstOrFail();
        $staff = User::where('role', 'staff')->firstOrFail();
        $student = User::where('role', 'user')->firstOrFail();
        $data = ['title' => 'Jadwal kuliah', 'body' => 'Kuliah dimulai pukul 08.00.'];
        $reports = route('praktikum.auth.reports');
        $users = route('praktikum.auth.users');

        $this->actingAs($admin)->get($users)->assertOk();
        $this->get($reports)->assertOk();
        $this->post(route('praktikum.auth.posts.store'), $data)->assertRedirect();
        $adminPost = Post::sole();

        $this->actingAs($staff)->get($users)->assertForbidden();
        $this->get($reports)->assertOk();
        $this->get(route('praktikum.auth.posts.edit', $adminPost))->assertForbidden();
        $this->put(route('praktikum.auth.posts.update', $adminPost), $data)->assertForbidden();
        $this->get(route('praktikum.auth.posts.create'))->assertOk();
        $this->post(route('praktikum.auth.posts.store'), $data + ['user_id' => $admin->id])->assertRedirect();
        $staffPost = Post::where('user_id', $staff->id)->sole();
        $this->get(route('praktikum.auth.posts.edit', $staffPost))->assertOk();
        $this->put(route('praktikum.auth.posts.update', $staffPost), $data)
            ->assertRedirect(route('praktikum.auth.posts.show', $staffPost));
        $this->delete(route('praktikum.auth.posts.destroy', $staffPost))->assertForbidden();

        Role::where('name', 'staff')->firstOrFail()->permissions()->detach();
        $this->get($reports)->assertForbidden();

        $this->actingAs($student)->get(route('praktikum.auth.posts.index'))->assertOk();
        $this->get(route('praktikum.auth.posts.show', $staffPost))->assertOk();
        $this->post(route('praktikum.auth.posts.store'), $data)->assertForbidden();
        $this->get($users)->assertForbidden();
        $this->get($reports)->assertForbidden();

        $this->actingAs($admin)->put(route('praktikum.auth.posts.update', $staffPost), $data)
            ->assertRedirect(route('praktikum.auth.posts.show', $staffPost));
        $this->delete(route('praktikum.auth.posts.destroy', $staffPost))
            ->assertRedirect(route('praktikum.auth.posts.index'));
        $this->assertModelMissing($staffPost);
    }

    public function test_login_attempts_are_rate_limited(): void
    {
        $credentials = ['email' => 'unregistered@example.test', 'password' => 'invalid'];

        for ($attempt = 0; $attempt < 5; $attempt++) {
            $this->post(route('login.store'), $credentials)->assertSessionHasErrors('email');
        }

        $this->post(route('login.store'), $credentials)->assertTooManyRequests();
    }
}
