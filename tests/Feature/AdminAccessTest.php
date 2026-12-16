<?php

use App\Enums\UserRole;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Hash;
use Livewire\Volt\Volt;

uses(RefreshDatabase::class);

it('redirects guests from admin dashboard to login', function () {
    $this->get('/admin')->assertRedirect('/login');
});

it('forbids customers from accessing admin dashboard', function () {
    $customer = User::factory()->customer()->create();

    $this->actingAs($customer)
        ->get('/admin')
        ->assertForbidden();
});

it('allows admins to access admin dashboard', function () {
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)
        ->get('/admin')
        ->assertOk()
        ->assertSee('Dashboard Admin');
});

it('enforces access-admin gate by user role', function () {
    $admin = User::factory()->admin()->create();
    $customer = User::factory()->customer()->create();

    expect(Gate::forUser($admin)->allows('access-admin'))->toBeTrue()
        ->and(Gate::forUser($customer)->allows('access-admin'))->toBeFalse();
});

it('seeds 1 admin and 2 customers with default password', function () {
    $this->seed(DatabaseSeeder::class);

    $admin = User::where('email', 'admin@example.com')->first();
    $customers = User::where('role', UserRole::Customer)->get();

    expect($admin)->not->toBeNull()
        ->and($admin->role)->toBe(UserRole::Admin)
        ->and(Hash::check('password', $admin->password))->toBeTrue()
        ->and($customers)->toHaveCount(2);
});

it('displays validation and auth errors in Indonesian', function () {
    $user = User::factory()->create();

    Volt::test('auth.login')
        ->set('email', $user->email)
        ->set('password', 'wrong-password')
        ->call('login')
        ->assertHasErrors(['email' => __('auth.failed')]);

    Volt::test('auth.login')
        ->set('email', '')
        ->set('password', '')
        ->call('login')
        ->assertHasErrors(['email' => 'Email wajib diisi.']);
});
