<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ __('Edit transaction') }}</h2>
    </x-slot>

    <x-page-card>
        <form method="POST" action="{{ route('transactions.update', $transaction) }}">
            @csrf
            @method('PUT')
            @include('transactions._form')
        </form>
    </x-page-card>
</x-app-layout>
