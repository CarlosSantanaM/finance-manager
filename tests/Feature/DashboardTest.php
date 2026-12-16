<?php

use App\Models\Account;
use App\Models\Category;
use App\Models\Transaction;
use App\Models\User;
use App\Services\DashboardSummary;

beforeEach(function () {
    $this->user = User::factory()->create();
    $this->account = Account::factory()->for($this->user)->create(['initial_balance' => 1000]);
    $this->salary = Category::factory()->for($this->user)->income()->create(['name' => 'Salary']);
    $this->rent = Category::factory()->for($this->user)->expense()->create(['name' => 'Rent']);

    $add = fn (Category $category, string $type, float $amount, string $date) => Transaction::factory()
        ->for($this->user)
        ->state(['type' => $type])
        ->create(['account_id' => $this->account->id, 'category_id' => $category->id, 'amount' => $amount, 'date' => $date]);

    $add($this->salary, 'income', 3000, '2026-03-05');
    $add($this->rent, 'expense', 1200, '2026-03-06');
    $add($this->rent, 'expense', 800, '2026-02-06');
});

it('summarises the selected month', function () {
    $summary = DashboardSummary::forMonth($this->user, '2026-03');

    expect($summary->totals())->toBe(['income' => 3000.0, 'expense' => 1200.0, 'net' => 1800.0])
        ->and($summary->totalBalance())->toBe(2000.0)
        ->and($summary->expensesByCategory()->all())->toBe([['name' => 'Rent', 'total' => 1200.0]]);
});

it('builds six months of evolution ending on the selected month', function () {
    $evolution = DashboardSummary::forMonth($this->user, '2026-03')->monthlyEvolution();

    expect($evolution['labels'])->toHaveCount(6)->and($evolution['labels'][5])->toBe('Mar/26')
        ->and($evolution['income'][5])->toBe(3000.0)
        ->and($evolution['expense'][4])->toBe(800.0);
});

it('ignores soft deleted transactions', function () {
    Transaction::where('amount', 1200)->first()->delete();

    expect(DashboardSummary::forMonth($this->user, '2026-03')->totals()['expense'])->toBe(0.0);
});

it('renders for a logged in user and falls back on an invalid month', function () {
    $this->actingAs($this->user)->get(route('dashboard', ['month' => 'garbage']))->assertOk();
    $this->actingAs($this->user)->get(route('dashboard', ['month' => '2026-03']))
        ->assertOk()
        ->assertSee('Rent');
});
