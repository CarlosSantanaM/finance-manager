<?php

use App\Models\Account;
use App\Models\Transaction;
use App\Models\User;

beforeEach(function () {
    $this->user = User::factory()->create();
});

it('shows only the current balance of the user accounts', function () {
    $account = Account::factory()->for($this->user)->create(['initial_balance' => 1000]);
    Transaction::factory()->for($this->user)->income()->create(['account_id' => $account->id, 'amount' => 500]);
    Transaction::factory()->for($this->user)->expense()->create(['account_id' => $account->id, 'amount' => 200]);
    Account::factory()->create(['name' => 'Someone else']);

    $this->actingAs($this->user)
        ->get(route('accounts.index'))
        ->assertOk()
        ->assertSee($account->name)
        ->assertDontSee('Someone else');

    expect($account->fresh()->balance)->toBe(1300.0);
});

it('creates an account', function () {
    $this->actingAs($this->user)
        ->post(route('accounts.store'), ['name' => 'Wallet', 'initial_balance' => 50])
        ->assertRedirect(route('accounts.index'));

    expect($this->user->accounts()->where('name', 'Wallet')->exists())->toBeTrue();
});

it('rejects a duplicated account name for the same user', function () {
    Account::factory()->for($this->user)->create(['name' => 'Wallet']);

    $this->actingAs($this->user)
        ->post(route('accounts.store'), ['name' => 'Wallet', 'initial_balance' => 0])
        ->assertSessionHasErrors('name');
});

it('forbids editing or deleting accounts from other users', function () {
    $foreign = Account::factory()->create();

    $this->actingAs($this->user)->get(route('accounts.edit', $foreign))->assertForbidden();
    $this->actingAs($this->user)
        ->put(route('accounts.update', $foreign), ['name' => 'Hacked', 'initial_balance' => 0])
        ->assertForbidden();
    $this->actingAs($this->user)->delete(route('accounts.destroy', $foreign))->assertForbidden();

    expect($foreign->fresh()->name)->not->toBe('Hacked');
});

it('deletes an account', function () {
    $account = Account::factory()->for($this->user)->create();

    $this->actingAs($this->user)
        ->delete(route('accounts.destroy', $account))
        ->assertRedirect(route('accounts.index'));

    $this->assertModelMissing($account);
});

it('requires authentication', function () {
    $this->get(route('accounts.index'))->assertRedirect(route('login'));
});
