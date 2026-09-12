<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\DatabaseTransactions;
use App\Models\User;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class RegistrationRedirectTest extends TestCase
{
    use DatabaseTransactions;

    public function test_registered_account_can_be_approved_as_hakim(): void
    {
        $admin = User::create([
            'name' => 'Admin Test',
            'email' => 'admin-registration@example.test',
            'password' => bcrypt('password'),
            'is_active' => true,
        ]);
        Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
        Role::firstOrCreate(['name' => 'hakim', 'guard_name' => 'web']);
        Role::firstOrCreate(['name' => 'user', 'guard_name' => 'web']);
        $admin->assignRole('admin');

        $response = $this->withoutMiddleware(\App\Http\Middleware\VerifyCsrfToken::class)
            ->post(route('register'), [
                'name' => 'Registered User',
                'email' => 'registered-user@gmail.com',
                'password' => 'Password123!',
                'password_confirmation' => 'Password123!',
            ]);

        $response->assertRedirect(route('login'));
        $registeredUser = User::where('email', 'registered-user@gmail.com')->firstOrFail();
        $this->assertDatabaseMissing('hakim', ['id_user' => $registeredUser->id]);
        $this->assertTrue($registeredUser->hasRole('user'));
        $this->actingAs($registeredUser)
            ->get(route('hakim.dashboard'))
            ->assertForbidden();

        $this->actingAs($admin);
        $this->get(route('admin.hakim.create'))
            ->assertOk()
            ->assertSee('registered-user@gmail.com');

        $this->post(route('admin.hakim.store'), [
            'user_id' => $registeredUser->id,
            'nip' => '123456789012345678',
            'status' => 'aktif',
        ])->assertRedirect(route('admin.hakim.index'));

        $this->assertDatabaseHas('hakim', [
            'id_user' => $registeredUser->id,
            'nama_hakim' => 'Registered User',
            'nip' => '123456789012345678',
        ]);
        $this->assertTrue($registeredUser->fresh()->hasRole('hakim'));
        $this->get(route('admin.hakim.create'))
            ->assertOk()
            ->assertDontSee('registered-user@gmail.com');

        $this->post(route('logout'));
        $this->post(route('login'), [
            'email' => 'registered-user@gmail.com',
            'password' => 'Password123!',
        ])->assertRedirect(route('hakim.dashboard'));
        $this->get(route('hakim.dashboard'))->assertOk();
    }
}