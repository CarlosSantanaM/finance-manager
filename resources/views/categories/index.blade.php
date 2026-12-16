<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ __('Categories') }}</h2>
            <a href="{{ route('categories.create') }}" class="text-sm font-medium text-indigo-600 hover:underline">{{ __('New category') }}</a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 grid gap-6 md:grid-cols-2">
            @foreach (App\Enums\TransactionType::cases() as $type)
                <div class="bg-white shadow-sm sm:rounded-lg p-6">
                    <h3 class="font-medium text-gray-900 mb-4">{{ $type->label() }}</h3>
                    <ul class="divide-y text-sm">
                        @forelse ($categories->get($type->value, collect()) as $category)
                            <li class="py-3 flex items-center justify-between">
                                <span>{{ __($category->name) }}
                                    <span class="text-gray-400">({{ $category->transactions_count }})</span>
                                </span>
                                <span class="whitespace-nowrap">
                                    <a href="{{ route('categories.edit', $category) }}" class="text-indigo-600 hover:underline">{{ __('Edit') }}</a>
                                    <form method="POST" action="{{ route('categories.destroy', $category) }}" class="inline"
                                          onsubmit="return confirm(@js(__('Delete this category?')))">
                                        @csrf
                                        @method('DELETE')
                                        <button class="ml-3 text-red-600 hover:underline">{{ __('Delete') }}</button>
                                    </form>
                                </span>
                            </li>
                        @empty
                            <li class="py-3 text-gray-500">{{ __('Nothing here yet.') }}</li>
                        @endforelse
                    </ul>
                </div>
            @endforeach
        </div>
    </div>
</x-app-layout>
