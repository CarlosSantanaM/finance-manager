<?php

use App\Models\User;

it('signs the demo user in on its own when demo mode is on', function () {
    config(['app.demo' => true]);

    $this->get(route('dashboard'))->assertOk();

    $this->assertAuthenticated();
    expect(User::where('email', 'demo@example.com')->count())->toBe(1);
});

it('reuses the existing demo user', function () {
    config(['app.demo' => true]);
    $demo = User::factory()->create(['email' => 'demo@example.com']);

    $this->get(route('dashboard'))->assertOk();

    $this->assertAuthenticatedAs($demo);
    expect(User::count())->toBe(1);
});

it('never shows the login screen in demo mode', function () {
    config(['app.demo' => true]);

    $this->get('/login')->assertRedirect(route('dashboard'));
});

it('shows the demo badge instead of the account menu', function () {
    config(['app.demo' => true]);

    $this->get(route('dashboard'))->assertSee('Demo')->assertDontSee('Log Out');
});

it('still requires login when demo mode is off', function () {
    config(['app.demo' => false]);

    $this->get(route('dashboard'))->assertRedirect(route('login'));
    $this->assertGuest();
});
