<?php

namespace Database\Seeders;

use App\Enums\TransactionType;
use App\Models\Account;
use App\Models\Category;
use App\Models\Transaction;
use App\Models\User;
use Carbon\CarbonInterface;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::factory()->create([
            'name' => 'Demo User',
            'email' => 'demo@example.com',
        ]);

        $accounts = collect([
            ['name' => 'Checking', 'initial_balance' => 2500],
            ['name' => 'Savings', 'initial_balance' => 10000],
            ['name' => 'Cash', 'initial_balance' => 300],
        ])->map(fn (array $data) => Account::create($data + ['user_id' => $user->id]));

        $incomeCategories = collect(['Salary', 'Freelance', 'Investments'])
            ->map(fn (string $name) => $this->category($user, $name, TransactionType::Income));

        $expenseCategories = collect(['Rent', 'Groceries', 'Transport', 'Leisure', 'Health', 'Subscriptions'])
            ->map(fn (string $name) => $this->category($user, $name, TransactionType::Expense));

        foreach (range(0, 5) as $monthsAgo) {
            $month = now()->subMonths($monthsAgo)->startOfMonth();

            $this->transaction($user, $accounts[0], $incomeCategories[0], TransactionType::Income, 'Monthly salary', 5200, $month->copy()->addDays(4));
            $this->transaction($user, $accounts[0], $expenseCategories[0], TransactionType::Expense, 'Rent', 1500, $month->copy()->addDays(5));

            Transaction::factory()
                ->count(12)
                ->expense()
                ->state(fn () => [
                    'user_id' => $user->id,
                    'account_id' => $accounts->random()->id,
                    'category_id' => $expenseCategories->skip(1)->random()->id,
                    'date' => $month->copy()->addDays(random_int(0, 26)),
                ])
                ->create();
        }
    }

    private function category(User $user, string $name, TransactionType $type): Category
    {
        return Category::create([
            'user_id' => $user->id,
            'name' => $name,
            'type' => $type,
        ]);
    }

    private function transaction(User $user, Account $account, Category $category, TransactionType $type, string $description, float $amount, CarbonInterface $date): Transaction
    {
        return Transaction::create([
            'user_id' => $user->id,
            'account_id' => $account->id,
            'category_id' => $category->id,
            'type' => $type,
            'description' => $description,
            'amount' => $amount,
            'date' => $date,
        ]);
    }
}
