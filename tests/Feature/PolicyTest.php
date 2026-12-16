<?php

use App\Models\Account;
use App\Models\Category;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Support\Facades\Gate;

beforeEach(function () {
    $this->owner = User::factory()->create();
    $this->other = User::factory()->create();
});

it('lets owners manage their own records', function (string $model) {
    $record = $model::factory()->for($this->owner)->create();

    foreach (['view', 'update', 'delete'] as $ability) {
        expect(Gate::forUser($this->owner)->allows($ability, $record))->toBeTrue();
    }
})->with([Account::class, Category::class, Transaction::class]);

it('blocks other users from touching records they do not own', function (string $model) {
    $record = $model::factory()->for($this->owner)->create();

    foreach (['view', 'update', 'delete'] as $ability) {
        expect(Gate::forUser($this->other)->denies($ability, $record))->toBeTrue();
    }
})->with([Account::class, Category::class, Transaction::class]);
