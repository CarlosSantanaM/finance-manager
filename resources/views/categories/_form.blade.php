@php($category ??= null)

<div class="space-y-6 max-w-lg">
    <div>
        <x-input-label for="name" :value="__('Name')" />
        <x-text-input id="name" name="name" type="text" class="mt-1 block w-full" :value="old('name', $category ? __($category->name) : null)" required autofocus />
        <x-input-error :messages="$errors->get('name')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="type" :value="__('Type')" />
        <select id="type" name="type" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
            @foreach (App\Enums\TransactionType::cases() as $type)
                <option value="{{ $type->value }}" @selected(old('type', $category?->type?->value) === $type->value)>{{ $type->label() }}</option>
            @endforeach
        </select>
        <x-input-error :messages="$errors->get('type')" class="mt-2" />
    </div>

    <div class="flex items-center gap-3">
        <x-primary-button>{{ __('Save') }}</x-primary-button>
        <a href="{{ route('categories.index') }}" class="text-sm text-gray-600 hover:underline">{{ __('Cancel') }}</a>
    </div>
</div>
