<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ __(config('app.name')) }}</title>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased bg-gray-100 text-gray-900">
        <div class="absolute top-4 right-4">
            <x-locale-switcher />
        </div>

        <div class="min-h-screen flex flex-col items-center justify-center px-6 text-center">
            <h1 class="text-4xl font-bold tracking-tight">{{ __(config('app.name')) }}</h1>
            <p class="mt-4 max-w-md text-gray-600">
                {{ __('Track accounts, categorise income and expenses, and see where your money goes each month.') }}
            </p>

            <div class="mt-8 flex items-center gap-4">
                @auth
                    <a href="{{ route('dashboard') }}" class="px-5 py-2.5 rounded-md bg-gray-800 text-white text-sm font-medium hover:bg-gray-700">{{ __('Open dashboard') }}</a>
                @else
                    <a href="{{ route('login') }}" class="px-5 py-2.5 rounded-md bg-gray-800 text-white text-sm font-medium hover:bg-gray-700">{{ __('Log in') }}</a>
                    <a href="{{ route('register') }}" class="px-5 py-2.5 rounded-md border border-gray-300 text-sm font-medium hover:bg-white">{{ __('Create account') }}</a>
                @endauth
            </div>
        </div>
    </body>
</html>
