<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminRegistrationTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_admin_can_manage_other_admin_accounts(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $other = User::factory()->create(['is_admin' => true]);

        $this->actingAs($admin)->get('/admin')->assertOk()
            ->assertSee(route('admin.products.create'))->assertSee(route('admin.users.index'))->assertSee(route('admin.products.index'));
        $this->get(route('admin.products.create'))->assertOk()->assertSee('Product name')->assertDontSee('View and manage administrator accounts');
        $this->get(route('admin.users.index'))->assertOk()->assertSee($other->email)->assertDontSee('Product name');
        $this->get(route('admin.products.index'))->assertOk()->assertSee('Your most recently added gemstones')->assertDontSee('View and manage administrator accounts');
        $this->put(route('admin.users.update', $other), [
            'name' => 'Updated Admin', 'email' => 'updated@example.com',
            'password' => 'new-password', 'password_confirmation' => 'new-password',
        ])->assertRedirect(route('admin.users.index'));
        $other->refresh();
        $this->assertSame('Updated Admin', $other->name);
        $this->assertSame('updated@example.com', $other->email);
        $this->assertTrue(Hash::check('new-password', $other->password));

        $this->delete(route('admin.users.destroy', $other))->assertRedirect(route('admin.users.index'));
        $this->assertModelMissing($other);
    }

    public function test_admin_management_checks_permissions_and_validation(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $other = User::factory()->create(['is_admin' => true]);
        $user = User::factory()->create();

        $this->put(route('admin.users.update', $other), [])->assertRedirect(route('login'));
        foreach (['admin.products.create', 'admin.products.index', 'admin.users.index'] as $route) {
            $this->get(route($route))->assertRedirect(route('login'));
        }
        $this->actingAs($user)->put(route('admin.users.update', $other), [])->assertForbidden();
        foreach (['admin.products.create', 'admin.products.index', 'admin.users.index'] as $route) {
            $this->get(route($route))->assertForbidden();
        }
        $this->delete(route('admin.users.destroy', $other))->assertForbidden();
        $this->actingAs($admin)->delete(route('admin.users.destroy', $admin))->assertForbidden();
        $this->delete(route('admin.users.destroy', $user))->assertNotFound();
        $this->put(route('admin.users.update', $other), [
            'name' => 'Admin', 'email' => $admin->email, 'password' => 'short',
        ])->assertSessionHasErrorsIn('admin'.$other->id, ['email', 'password']);
        $this->assertModelExists($other);
    }

    public function test_admin_sign_in_redirects_to_dashboard_even_with_a_previous_destination(): void
    {
        $admin = User::factory()->create(['is_admin' => true, 'password' => 'secure-password']);

        $this->withSession(['url.intended' => route('admin.register')])
            ->post('/slogin', ['email' => $admin->email, 'password' => 'secure-password'])
            ->assertRedirect(route('admin.index'));

        $this->get('/admin')->assertOk();
    }

    public function test_guest_can_create_an_admin_who_can_sign_in(): void
    {
        $this->get('/crt')->assertOk()->assertSee('Create admin account');

        $this->post('/crt', [
            'name' => 'New Admin',
            'email' => 'new@example.com',
            'password' => 'secure-password',
            'password_confirmation' => 'secure-password',
        ])->assertRedirect(route('admin.register'))->assertSessionHas('success');

        $created = User::where('email', 'new@example.com')->firstOrFail();
        $this->assertTrue((bool) $created->is_admin);
        $this->assertTrue(Hash::check('secure-password', $created->password));
        $this->post('/slogin', ['email' => 'new@example.com', 'password' => 'secure-password'])->assertRedirect(route('admin.index'));
        $this->assertAuthenticatedAs($created);
    }

    public function test_invalid_admin_details_are_rejected(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        $this->post('/crt', [
            'name' => '',
            'email' => $admin->email,
            'password' => 'short',
            'password_confirmation' => 'different',
        ])->assertSessionHasErrors(['name', 'email', 'password']);
        $this->assertDatabaseCount('users', 1);
    }
}
