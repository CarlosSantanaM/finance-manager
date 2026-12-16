@php($account ??= null)

<div class="space-y-6 max-w-lg">
    <div>
        <x-input-label for="name" :value="__('Name')" />
        <x-text-input id="name" name="name" type="text" class="mt-1 block w-full" :value="old('name', $account ? __($account->name) : null)" required autofocus />
        <x-input-error :messages="$errors->get('name')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="initial_balance" :value="__('Initial balance')" />
        <x-text-input id="initial_balance" name="initial_balance" type="number" step="0.01" class="mt-1 block w-full" :value="old('initial_balance', $account?->initial_balance ?? '0.00')" required />
        <x-input-error :messages="$errors->get('initial_balance')" class="mt-2" />
    </div>

    <div class="flex items-center gap-3">
        <x-primary-button>{{ __('Save') }}</x-primary-button>
        <a href="{{ route('accounts.index') }}" class="text-sm text-gray-600 hover:underline">{{ __('Cancel') }}</a>
    </div>
</div>
