<?php

namespace App\Services;

use App\Enums\TransactionType;
use App\Models\Account;
use App\Models\Transaction;
use App\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Support\Collection;

class DashboardSummary
{
    public function __construct(private User $user, private CarbonImmutable $month) {}

    public static function forMonth(User $user, ?string $month = null): self
    {
        $date = $month && preg_match('/^\d{4}-\d{2}$/', $month)
            ? CarbonImmutable::createFromFormat('Y-m-d', $month.'-01')
            : CarbonImmutable::now();

        return new self($user, $date->startOfMonth());
    }

    public function month(): CarbonImmutable
    {
        return $this->month;
    }

    public function totalBalance(): float
    {
        $initial = (float) Account::where('user_id', $this->user->id)->sum('initial_balance');

        $net = $this->user->transactions()
            ->selectRaw('type, sum(amount) as total')
            ->groupBy('type')
            ->pluck('total', 'type');

        return round($initial + (float) ($net['income'] ?? 0) - (float) ($net['expense'] ?? 0), 2);
    }

    /** @return array{income: float, expense: float, net: float} */
    public function totals(): array
    {
        $rows = $this->user->transactions()
            ->between($this->month->toDateString(), $this->month->endOfMonth()->toDateString())
            ->selectRaw('type, sum(amount) as total')
            ->groupBy('type')
            ->pluck('total', 'type');

        $income = round((float) ($rows[TransactionType::Income->value] ?? 0), 2);
        $expense = round((float) ($rows[TransactionType::Expense->value] ?? 0), 2);

        return ['income' => $income, 'expense' => $expense, 'net' => round($income - $expense, 2)];
    }

    /** @return Collection<int, array{name: string, total: float}> */
    public function expensesByCategory(): Collection
    {
        return $this->user->transactions()
            ->join('categories', 'categories.id', '=', 'transactions.category_id')
            ->between($this->month->toDateString(), $this->month->endOfMonth()->toDateString())
            ->where('transactions.type', TransactionType::Expense->value)
            ->selectRaw('categories.name as name, sum(transactions.amount) as total')
            ->groupBy('categories.name')
            ->orderByDesc('total')
            ->toBase()
            ->get()
            ->map(fn (object $row) => ['name' => (string) $row->name, 'total' => round((float) $row->total, 2)]);
    }

    /** @return array{labels: list<string>, income: list<float>, expense: list<float>} */
    public function monthlyEvolution(int $months = 6): array
    {
        $start = $this->month->subMonths($months - 1);

        $rows = $this->user->transactions()
            ->between($start->toDateString(), $this->month->endOfMonth()->toDateString())
            ->get(['type', 'amount', 'date'])
            ->groupBy(fn ($t) => $t->date->format('Y-m'));

        $labels = $income = $expense = [];

        for ($i = 0; $i < $months; $i++) {
            $key = $start->addMonths($i)->format('Y-m');
            $group = $rows->get($key, collect());

            $labels[] = $start->addMonths($i)->translatedFormat('M/y');
            $income[] = round((float) $group->where('type', TransactionType::Income)->sum('amount'), 2);
            $expense[] = round((float) $group->where('type', TransactionType::Expense)->sum('amount'), 2);
        }

        return compact('labels', 'income', 'expense');
    }

    /** @return Collection<int, Transaction> */
    public function recent(int $limit = 5): Collection
    {
        return $this->user->transactions()
            ->with(['account', 'category'])
            ->latest('date')
            ->latest('id')
            ->limit($limit)
            ->get();
    }
}
