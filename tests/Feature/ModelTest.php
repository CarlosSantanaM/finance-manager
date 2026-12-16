<?php

use App\Enums\TransactionType;
use App\Models\Account;
use App\Models\Category;
use App\Models\Transaction;
use App\Models\User;

it('computes the balance from the initial balance and transactions', function () {
    $user = User::factory()->create();
    $account = Account::factory()->for($user)->create(['initial_balance' => 100]);

    Transaction::factory()->for($user)->income()->create(['account_id' => $account->id, 'amount' => 250.75]);
    Transaction::factory()->for($user)->expense()->create(['account_id' => $account->id, 'amount' => 80.25]);

    expect($account->balance)->toBe(270.5)
        ->and(Account::withBalance()->find($account->id)->balance)->toBe(270.5);
});

it('has a balance equal to the initial balance when empty', function () {
    $account = Account::factory()->create(['initial_balance' => 35]);

    expect($account->balance)->toBe(35.0);
});

it('excludes soft deleted transactions from the balance', function () {
    $user = User::factory()->create();
    $account = Account::factory()->for($user)->create(['initial_balance' => 0]);
    $transaction = Transaction::factory()->for($user)->income()->create(['account_id' => $account->id, 'amount' => 500]);

    $transaction->delete();

    expect(Account::withBalance()->find($account->id)->balance)->toBe(0.0);
});

it('casts the type to the enum', function () {
    $category = Category::factory()->income()->create();

    expect($category->type)->toBe(TransactionType::Income)
        ->and(TransactionType::Expense->label())->toBe('Expense');
});

it('scopes transactions by type and date range', function () {
    $user = User::factory()->create();
    $dates = ['2026-01-10', '2026-02-10', '2026-03-10'];

    foreach ($dates as $date) {
        Transaction::factory()->for($user)->expense()->create(['date' => $date]);
    }
    Transaction::factory()->for($user)->income()->create(['date' => '2026-02-11']);

    expect(Transaction::ofType(TransactionType::Expense)->count())->toBe(3)
        ->and(Transaction::between('2026-02-01', '2026-02-28')->count())->toBe(2)
        ->and(Transaction::filter(['type' => 'income', 'from' => '2026-02-01'])->count())->toBe(1);
});

it('removes owned data when the user is deleted', function () {
    $transaction = Transaction::factory()->create();

    $transaction->user->delete();

    expect(Account::count())->toBe(0)
        ->and(Category::count())->toBe(0)
        ->and(Transaction::withTrashed()->count())->toBe(0);
});
