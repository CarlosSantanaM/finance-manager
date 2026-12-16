<div class="flex items-center gap-1 text-sm">
    @foreach (config('app.available_locales') as $code => $label)
        <a href="{{ route('locale.switch', $code) }}"
           @class([
               'px-2 py-1 rounded-md font-medium',
               'bg-gray-800 text-white' => app()->getLocale() === $code,
               'text-gray-500 hover:text-gray-800' => app()->getLocale() !== $code,
           ])>{{ $label }}</a>
    @endforeach
</div>
