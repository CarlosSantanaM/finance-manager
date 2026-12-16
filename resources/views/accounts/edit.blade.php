<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ __('Edit account') }}</h2>
    </x-slot>

    <x-page-card>
        <form method="POST" action="{{ route('accounts.update', $account) }}">
            @csrf
            @method('PUT')
            @include('accounts._form')
        </form>
    </x-page-card>
</x-app-layout>
