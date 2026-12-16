@if (session('status'))
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 pt-6">
        <div class="rounded-md bg-green-50 border border-green-200 px-4 py-3 text-sm text-green-800">
            {{ session('status') }}
        </div>
    </div>
@endif

@if ($errors->has('category'))
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 pt-6">
        <div class="rounded-md bg-red-50 border border-red-200 px-4 py-3 text-sm text-red-800">
            {{ $errors->first('category') }}
        </div>
    </div>
@endif
