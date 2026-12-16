<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ __('Dashboard') }}</h2>
            <form method="GET" class="flex items-center gap-2">
                <input type="month" name="month" value="{{ $month->format('Y-m') }}" onchange="this.form.submit()"
                       class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm text-sm">
            </form>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                @php
                    $cards = [
                        [__('Total balance'), $totalBalance, $totalBalance < 0 ? 'text-red-600' : 'text-gray-900'],
                        [__('Income'), $totals['income'], 'text-green-600'],
                        [__('Expenses'), $totals['expense'], 'text-red-600'],
                        [__('Net'), $totals['net'], $totals['net'] < 0 ? 'text-red-600' : 'text-green-600'],
                    ];
                @endphp
                @foreach ($cards as [$label, $value, $color])
                    <div class="bg-white shadow-sm sm:rounded-lg p-5">
                        <p class="text-sm text-gray-500">{{ $label }}</p>
                        <p class="mt-1 text-2xl font-semibold {{ $color }}">{{ Number::currency($value, 'BRL') }}</p>
                    </div>
                @endforeach
            </div>

            <div class="grid gap-6 lg:grid-cols-3">
                <div class="bg-white shadow-sm sm:rounded-lg p-6 lg:col-span-2">
                    <h3 class="font-medium text-gray-900 mb-4">{{ __('Last 6 months') }}</h3>
                    <div class="h-72">
                        <canvas id="evolution-chart"
                                data-chart='@json($evolution)'
                                data-income-label="{{ __('Income') }}"
                                data-expense-label="{{ __('Expenses') }}"
                                data-locale="{{ str_replace('_', '-', app()->getLocale()) }}"></canvas>
                    </div>
                </div>

                <div class="bg-white shadow-sm sm:rounded-lg p-6">
                    <h3 class="font-medium text-gray-900 mb-4">{{ __('Expenses by category') }}</h3>
                    @php($max = max($byCategory->max('total') ?? 0, 1))
                    <ul class="space-y-3 text-sm">
                        @forelse ($byCategory as $row)
                            <li>
                                <div class="flex justify-between">
                                    <span>{{ __($row['name']) }}</span>
                                    <span class="text-gray-600">{{ Number::currency($row['total'], 'BRL') }}</span>
                                </div>
                                <div class="mt-1 h-2 rounded bg-gray-100">
                                    <div class="h-2 rounded bg-indigo-500" style="width: {{ round($row['total'] / $max * 100) }}%"></div>
                                </div>
                            </li>
                        @empty
                            <li class="text-gray-500">{{ __('No expenses this month.') }}</li>
                        @endforelse
                    </ul>
                </div>
            </div>

            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="font-medium text-gray-900">{{ __('Recent transactions') }}</h3>
                    <a href="{{ route('transactions.index') }}" class="text-sm text-indigo-600 hover:underline">{{ __('View all') }}</a>
                </div>
                <ul class="divide-y text-sm">
                    @forelse ($recent as $transaction)
                        <li class="py-3 flex justify-between">
                            <span>{{ __($transaction->description ?: $transaction->category->name) }}
                                <span class="text-gray-400">· {{ $transaction->date->format('d/m/Y') }}</span>
                            </span>
                            <span class="font-medium {{ $transaction->type === App\Enums\TransactionType::Income ? 'text-green-600' : 'text-red-600' }}">
                                {{ $transaction->type === App\Enums\TransactionType::Income ? '+' : '−' }}{{ Number::currency($transaction->amount, 'BRL') }}
                            </span>
                        </li>
                    @empty
                        <li class="py-3 text-gray-500">{{ __('No transactions yet.') }}</li>
                    @endforelse
                </ul>
            </div>
        </div>
    </div>
</x-app-layout>
