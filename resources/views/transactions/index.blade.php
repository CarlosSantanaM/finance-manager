@php($selectClass = 'mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm text-sm')

<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Transactions</h2>
            <div class="flex items-center gap-4 text-sm font-medium">
                <a href="{{ route('transactions.export', request()->query()) }}" class="text-gray-600 hover:underline">Export CSV</a>
                <a href="{{ route('transactions.create') }}" class="text-indigo-600 hover:underline">New transaction</a>
            </div>
        </div>
    </x-slot>

    <x-page-card>
        <form method="GET" class="grid gap-4 sm:grid-cols-3 lg:grid-cols-6 items-end mb-6">
            <div>
                <x-input-label for="from" value="From" />
                <x-text-input id="from" name="from" type="date" class="mt-1 block w-full text-sm" :value="$filters['from'] ?? ''" />
            </div>
            <div>
                <x-input-label for="to" value="To" />
                <x-text-input id="to" name="to" type="date" class="mt-1 block w-full text-sm" :value="$filters['to'] ?? ''" />
            </div>
            <div>
                <x-input-label for="type" value="Type" />
                <select id="type" name="type" class="{{ $selectClass }}">
                    <option value="">All</option>
                    @foreach (App\Enums\TransactionType::cases() as $type)
                        <option value="{{ $type->value }}" @selected(($filters['type'] ?? null) === $type->value)>{{ $type->label() }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <x-input-label for="account_id" value="Account" />
                <select id="account_id" name="account_id" class="{{ $selectClass }}">
                    <option value="">All</option>
                    @foreach ($accounts as $account)
                        <option value="{{ $account->id }}" @selected((string) ($filters['account_id'] ?? '') === (string) $account->id)>{{ $account->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <x-input-label for="category_id" value="Category" />
                <select id="category_id" name="category_id" class="{{ $selectClass }}">
                    <option value="">All</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" @selected((string) ($filters['category_id'] ?? '') === (string) $category->id)>{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex items-center gap-3">
                <x-primary-button>Filter</x-primary-button>
                <a href="{{ route('transactions.index') }}" class="text-sm text-gray-600 hover:underline">Clear</a>
            </div>
        </form>

        <table class="min-w-full text-sm">
            <thead>
                <tr class="text-left text-gray-500 border-b">
                    <th class="py-2 font-medium">Date</th>
                    <th class="py-2 font-medium">Description</th>
                    <th class="py-2 font-medium">Category</th>
                    <th class="py-2 font-medium">Account</th>
                    <th class="py-2 font-medium text-right">Amount</th>
                    <th class="py-2"></th>
                </tr>
            </thead>
            <tbody class="divide-y">
                @forelse ($transactions as $transaction)
                    <tr>
                        <td class="py-3 whitespace-nowrap">{{ $transaction->date->format('d/m/Y') }}</td>
                        <td class="py-3">{{ $transaction->description ?: '—' }}</td>
                        <td class="py-3">{{ $transaction->category->name }}</td>
                        <td class="py-3">{{ $transaction->account->name }}</td>
                        <td class="py-3 text-right whitespace-nowrap font-medium {{ $transaction->type === App\Enums\TransactionType::Income ? 'text-green-600' : 'text-red-600' }}">
                            {{ $transaction->type === App\Enums\TransactionType::Income ? '+' : '−' }}
                            {{ Number::currency($transaction->amount, 'BRL', 'pt_BR') }}
                        </td>
                        <td class="py-3 text-right whitespace-nowrap">
                            <a href="{{ route('transactions.edit', $transaction) }}" class="text-indigo-600 hover:underline">Edit</a>
                            <form method="POST" action="{{ route('transactions.destroy', $transaction) }}" class="inline"
                                  onsubmit="return confirm('Delete this transaction?')">
                                @csrf
                                @method('DELETE')
                                <button class="ml-3 text-red-600 hover:underline">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="py-6 text-center text-gray-500">No transactions found.</td></tr>
                @endforelse
            </tbody>
        </table>

        <div class="mt-6">{{ $transactions->links() }}</div>
    </x-page-card>
</x-app-layout>
