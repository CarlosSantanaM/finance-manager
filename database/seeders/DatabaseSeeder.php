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
    /**
     * Expense categories and the descriptions used for their sample transactions.
     * Names are translated with the locale active when seeding (APP_LOCALE).
     */
    private const EXPENSES = [
        'Groceries' => ['Supermarket', 'Farmers market', 'Bakery'],
        'Transport' => ['Fuel', 'Bus pass', 'Ride share'],
        'Leisure' => ['Cinema', 'Restaurant', 'Concert tickets'],
        'Health' => ['Pharmacy', 'Dentist', 'Gym membership'],
        'Subscriptions' => ['Streaming service', 'Music plan', 'Cloud storage'],
    ];

    public function run(): void
    {
        $user = User::factory()->create([
            'name' => 'Demo User',
            'email' => 'demo@example.com',
        ]);

        $accounts = collect([
            ['name' => __('Checking'), 'initial_balance' => 2500],
            ['name' => __('Savings'), 'initial_balance' => 10000],
            ['name' => __('Cash'), 'initial_balance' => 300],
        ])->map(fn (array $data) => Account::create($data + ['user_id' => $user->id]));

        $salary = $this->category($user, __('Salary'), TransactionType::Income);
        $freelance = $this->category($user, __('Freelance'), TransactionType::Income);
        $rent = $this->category($user, __('Rent'), TransactionType::Expense);

        $expenseCategories = collect(self::EXPENSES)->map(
            fn (array $descriptions, string $name) => $this->category($user, __($name), TransactionType::Expense)
        );

        foreach (range(0, 5) as $monthsAgo) {
            $month = now()->subMonths($monthsAgo)->startOfMonth();

            $this->transaction($user, $accounts[0], $salary, TransactionType::Income, __('Monthly salary'), 5200, $month->copy()->addDays(4));
            $this->transaction($user, $accounts[0], $rent, TransactionType::Expense, __('Rent'), 1500, $month->copy()->addDays(5));

            if ($monthsAgo % 2 === 0) {
                $this->transaction($user, $accounts[1], $freelance, TransactionType::Income, __('Freelance project'), random_int(600, 1800), $month->copy()->addDays(random_int(10, 20)));
            }

            foreach (self::EXPENSES as $name => $descriptions) {
                foreach (range(1, random_int(2, 3)) as $ignored) {
                    $this->transaction(
                        $user,
                        $accounts->random(),
                        $expenseCategories[$name],
                        TransactionType::Expense,
                        __($descriptions[array_rand($descriptions)]),
                        random_int(1500, 22000) / 100,
                        $month->copy()->addDays(random_int(0, 26)),
                    );
                }
            }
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
            'date' => $date->isFuture() ? now() : $date,
        ]);
    }
}
