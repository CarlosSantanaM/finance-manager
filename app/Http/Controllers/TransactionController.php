<?php

namespace App\Http\Controllers;

use App\Enums\TransactionType;
use App\Http\Requests\TransactionRequest;
use App\Models\Transaction;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class TransactionController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $this->filters($request);

        $transactions = $this->filteredQuery($request, $filters)
            ->with(['account', 'category'])
            ->paginate(15)
            ->withQueryString();

        return view('transactions.index', [
            'transactions' => $transactions,
            'filters' => $filters,
            'accounts' => $request->user()->accounts()->orderBy('name')->get(['id', 'name']),
            'categories' => $request->user()->categories()->orderBy('name')->get(['id', 'name', 'type']),
        ]);
    }

    public function create(Request $request): View
    {
        return view('transactions.create', $this->formData($request));
    }

    public function store(TransactionRequest $request): RedirectResponse
    {
        $request->user()->transactions()->create($request->validated());

        return redirect()->route('transactions.index')->with('status', __('Transaction created.'));
    }

    public function edit(Request $request, Transaction $transaction): View
    {
        Gate::authorize('update', $transaction);

        return view('transactions.edit', $this->formData($request) + compact('transaction'));
    }

    public function update(TransactionRequest $request, Transaction $transaction): RedirectResponse
    {
        Gate::authorize('update', $transaction);

        $transaction->update($request->validated());

        return redirect()->route('transactions.index')->with('status', __('Transaction updated.'));
    }

    public function destroy(Transaction $transaction): RedirectResponse
    {
        Gate::authorize('delete', $transaction);

        $transaction->delete();

        return redirect()->route('transactions.index')->with('status', __('Transaction deleted.'));
    }

    public function export(Request $request): StreamedResponse
    {
        $query = $this->filteredQuery($request, $this->filters($request))->with(['account', 'category']);

        return response()->streamDownload(function () use ($query) {
            $out = fopen('php://output', 'w');
            fputcsv($out, [__('Date'), __('Type'), __('Account'), __('Category'), __('Description'), __('Amount')]);

            $query->lazy()->each(fn (Transaction $t) => fputcsv($out, [
                $t->date->toDateString(),
                $t->type->value,
                __($t->account->name),
                __($t->category->name),
                $t->description ? __($t->description) : '',
                $t->amount,
            ]));

            fclose($out);
        }, 'transactions-'.now()->format('Y-m-d').'.csv', ['Content-Type' => 'text/csv']);
    }

    /** @return array<string, mixed> */
    private function filters(Request $request): array
    {
        $userId = $request->user()->id;

        return $request->validate([
            'from' => ['nullable', 'date'],
            'to' => ['nullable', 'date'],
            'account_id' => ['nullable', Rule::exists('accounts', 'id')->where('user_id', $userId)],
            'category_id' => ['nullable', Rule::exists('categories', 'id')->where('user_id', $userId)],
            'type' => ['nullable', Rule::enum(TransactionType::class)],
        ]);
    }

    /**
     * @param  array<string, mixed>  $filters
     * @return Builder<Transaction>
     */
    private function filteredQuery(Request $request, array $filters): Builder
    {
        return Transaction::query()
            ->where('user_id', $request->user()->id)
            ->filter($filters)
            ->latest('date')
            ->latest('id');
    }

    /** @return array<string, mixed> */
    private function formData(Request $request): array
    {
        return [
            'accounts' => $request->user()->accounts()->orderBy('name')->get(['id', 'name']),
            'categories' => $request->user()->categories()->orderBy('name')->get(['id', 'name', 'type']),
        ];
    }
}
