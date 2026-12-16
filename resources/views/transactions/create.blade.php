<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ __('New transaction') }}</h2>
    </x-slot>

    <x-page-card>
        <form method="POST" action="{{ route('transactions.store') }}">
            @csrf
            @include('transactions._form')
        </form>
    </x-page-card>
</x-app-layout>
