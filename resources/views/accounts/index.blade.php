<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ __('Accounts') }}</h2>
            <a href="{{ route('accounts.create') }}" class="text-sm font-medium text-indigo-600 hover:underline">{{ __('New account') }}</a>
        </div>
    </x-slot>

    <x-page-card>
        <table class="min-w-full text-sm">
            <thead>
                <tr class="text-left text-gray-500 border-b">
                    <th class="py-2 font-medium">{{ __('Name') }}</th>
                    <th class="py-2 font-medium text-right">{{ __('Initial balance') }}</th>
                    <th class="py-2 font-medium text-right">{{ __('Current balance') }}</th>
                    <th class="py-2"></th>
                </tr>
            </thead>
            <tbody class="divide-y">
                @forelse ($accounts as $account)
                    <tr>
                        <td class="py-3">{{ __($account->name) }}</td>
                        <td class="py-3 text-right">{{ Number::currency($account->initial_balance, 'BRL') }}</td>
                        <td class="py-3 text-right font-medium {{ $account->balance < 0 ? 'text-red-600' : 'text-gray-900' }}">
                            {{ Number::currency($account->balance, 'BRL') }}
                        </td>
                        <td class="py-3 text-right whitespace-nowrap">
                            <a href="{{ route('accounts.edit', $account) }}" class="text-indigo-600 hover:underline">{{ __('Edit') }}</a>
                            <form method="POST" action="{{ route('accounts.destroy', $account) }}" class="inline"
                                  onsubmit="return confirm(@js(__('Delete this account and all of its transactions?')))">
                                @csrf
                                @method('DELETE')
                                <button class="ml-3 text-red-600 hover:underline">{{ __('Delete') }}</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="py-6 text-center text-gray-500">{{ __('No accounts yet.') }}</td></tr>
                @endforelse
            </tbody>
        </table>
    </x-page-card>
</x-app-layout>
