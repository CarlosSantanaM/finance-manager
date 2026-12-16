<?php

use App\Models\Account;
use App\Models\Category;
use App\Models\Transaction;
use App\Models\User;

beforeEach(function () {
    $this->user = User::factory()->create();
    $this->account = Account::factory()->for($this->user)->create();
    $this->expense = Category::factory()->for($this->user)->expense()->create();
    $this->income = Category::factory()->for($this->user)->income()->create();
});

function payload(array $overrides = []): array
{
    return array_merge([
        'type' => 'expense',
        'amount' => 42.5,
        'date' => '2026-03-10',
        'description' => 'Lunch',
    ], $overrides);
}

it('creates a transaction', function () {
    $this->actingAs($this->user)
        ->post(route('transactions.store'), payload([
            'account_id' => $this->account->id,
            'category_id' => $this->expense->id,
        ]))
        ->assertRedirect(route('transactions.index'));

    expect($this->user->transactions()->count())->toBe(1);
});

it('rejects an account that belongs to someone else', function () {
    $foreign = Account::factory()->create();

    $this->actingAs($this->user)
        ->post(route('transactions.store'), payload([
            'account_id' => $foreign->id,
            'category_id' => $this->expense->id,
        ]))
        ->assertSessionHasErrors('account_id');
});

it('rejects a category that belongs to someone else', function () {
    $foreign = Category::factory()->expense()->create();

    $this->actingAs($this->user)
        ->post(route('transactions.store'), payload([
            'account_id' => $this->account->id,
            'category_id' => $foreign->id,
        ]))
        ->assertSessionHasErrors('category_id');
});

it('rejects a category whose type does not match', function () {
    $this->actingAs($this->user)
        ->post(route('transactions.store'), payload([
            'account_id' => $this->account->id,
            'category_id' => $this->income->id,
        ]))
        ->assertSessionHasErrors('category_id');
});

it('rejects zero and negative amounts', function (float $amount) {
    $this->actingAs($this->user)
        ->post(route('transactions.store'), payload([
            'account_id' => $this->account->id,
            'category_id' => $this->expense->id,
            'amount' => $amount,
        ]))
        ->assertSessionHasErrors('amount');
})->with([0, -10]);

it('updates and soft deletes a transaction', function () {
    $transaction = Transaction::factory()->for($this->user)->create([
        'account_id' => $this->account->id,
        'category_id' => $this->expense->id,
    ]);

    $this->actingAs($this->user)
        ->put(route('transactions.update', $transaction), payload([
            'account_id' => $this->account->id,
            'category_id' => $this->expense->id,
            'amount' => 99,
        ]))
        ->assertRedirect(route('transactions.index'));

    expect($transaction->fresh()->amount)->toBe('99.00');

    $this->actingAs($this->user)->delete(route('transactions.destroy', $transaction));

    $this->assertSoftDeleted($transaction);
});

it('forbids changing transactions from other users', function () {
    $foreign = Transaction::factory()->create();

    $this->actingAs($this->user)->get(route('transactions.edit', $foreign))->assertForbidden();
    $this->actingAs($this->user)->delete(route('transactions.destroy', $foreign))->assertForbidden();
});

it('filters the listing by type and period', function () {
    Transaction::factory()->for($this->user)->create([
        'account_id' => $this->account->id, 'category_id' => $this->expense->id,
        'description' => 'Old expense', 'date' => '2026-01-05',
    ]);
    Transaction::factory()->for($this->user)->create([
        'account_id' => $this->account->id, 'category_id' => $this->expense->id,
        'description' => 'March expense', 'date' => '2026-03-05',
    ]);
    Transaction::factory()->for($this->user)->income()->create([
        'account_id' => $this->account->id, 'category_id' => $this->income->id,
        'description' => 'March income', 'date' => '2026-03-06',
    ]);

    $this->actingAs($this->user)
        ->get(route('transactions.index', ['type' => 'expense', 'from' => '2026-03-01', 'to' => '2026-03-31']))
        ->assertOk()
        ->assertSee('March expense')
        ->assertDontSee('Old expense')
        ->assertDontSee('March income');
});

it('never lists transactions from other users', function () {
    Transaction::factory()->create(['description' => 'Foreign entry']);

    $this->actingAs($this->user)
        ->get(route('transactions.index'))
        ->assertDontSee('Foreign entry');
});

it('exports the filtered transactions as csv', function () {
    Transaction::factory()->for($this->user)->create([
        'account_id' => $this->account->id, 'category_id' => $this->expense->id,
        'description' => 'Exported row', 'amount' => 12.34, 'date' => '2026-03-05',
    ]);
    Transaction::factory()->create(['description' => 'Foreign entry']);

    $response = $this->actingAs($this->user)->get(route('transactions.export'));

    $response->assertOk()->assertDownload();
    $csv = $response->streamedContent();

    expect($csv)->toContain('Date,Type,Account,Category,Description,Amount')
        ->toContain('2026-03-05,expense')
        ->toContain('Exported row')
        ->not->toContain('Foreign entry');
});

it('renders the create and edit forms', function () {
    $transaction = Transaction::factory()->for($this->user)->create([
        'account_id' => $this->account->id,
        'category_id' => $this->expense->id,
    ]);

    $this->actingAs($this->user)->get(route('transactions.create'))->assertOk()->assertSee($this->account->name);
    $this->actingAs($this->user)->get(route('transactions.edit', $transaction))->assertOk();
    $this->actingAs($this->user)->get(route('accounts.create'))->assertOk();
    $this->actingAs($this->user)->get(route('categories.create'))->assertOk();
});
