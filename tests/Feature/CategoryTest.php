<?php

use App\Models\Category;
use App\Models\Transaction;
use App\Models\User;

beforeEach(function () {
    $this->user = User::factory()->create();
});

it('creates a category', function () {
    $this->actingAs($this->user)
        ->post(route('categories.store'), ['name' => 'Food', 'type' => 'expense'])
        ->assertRedirect(route('categories.index'));

    expect($this->user->categories()->where('name', 'Food')->exists())->toBeTrue();
});

it('allows the same name with a different type', function () {
    Category::factory()->for($this->user)->expense()->create(['name' => 'Other']);

    $this->actingAs($this->user)
        ->post(route('categories.store'), ['name' => 'Other', 'type' => 'income'])
        ->assertSessionHasNoErrors();
});

it('rejects the same name and type twice', function () {
    Category::factory()->for($this->user)->expense()->create(['name' => 'Food']);

    $this->actingAs($this->user)
        ->post(route('categories.store'), ['name' => 'Food', 'type' => 'expense'])
        ->assertSessionHasErrors('name');
});

it('rejects an unknown type', function () {
    $this->actingAs($this->user)
        ->post(route('categories.store'), ['name' => 'Food', 'type' => 'transfer'])
        ->assertSessionHasErrors('type');
});

it('does not delete a category that has transactions', function () {
    $transaction = Transaction::factory()->for($this->user)->create();

    $this->actingAs($this->user)
        ->delete(route('categories.destroy', $transaction->category))
        ->assertSessionHasErrors('category');

    $this->assertModelExists($transaction->category);
});

it('forbids touching categories from other users', function () {
    $foreign = Category::factory()->create();

    $this->actingAs($this->user)->delete(route('categories.destroy', $foreign))->assertForbidden();
});
