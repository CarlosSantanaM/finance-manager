<?php

use App\Models\User;
use Database\Seeders\DatabaseSeeder;

it('stores the chosen language and goes back', function () {
    $this->withHeader('referer', url('/transactions'))
        ->get(route('locale.switch', 'pt_BR'))
        ->assertRedirect(url('/transactions'))
        ->assertSessionHas('locale', 'pt_BR');
});

it('falls back to the dashboard when there is no usable referer', function () {
    $this->get(route('locale.switch', 'pt_BR'))->assertRedirect(route('dashboard'));

    $this->withHeader('referer', 'https://elsewhere.test/page')
        ->get(route('locale.switch', 'en'))
        ->assertRedirect(route('dashboard'));
});

it('rejects unsupported languages', function () {
    $this->get(route('locale.switch', 'xx'))->assertNotFound();
});

it('renders the interface in Portuguese', function () {
    $this->actingAs(User::factory()->create())
        ->withSession(['locale' => 'pt_BR'])
        ->get(route('dashboard'))
        ->assertSee('Saldo total')
        ->assertSee('Despesas por categoria')
        ->assertDontSee('Total balance');
});

it('formats money according to the language', function () {
    $user = User::factory()->create();

    $this->actingAs($user)->withSession(['locale' => 'pt_BR'])->get(route('dashboard'))->assertSee("R$\u{A0}0,00", false);
    $this->actingAs($user)->withSession(['locale' => 'en'])->get(route('dashboard'))->assertSee('R$0.00', false);
});

it('translates validation messages', function () {
    $this->actingAs(User::factory()->create())
        ->withSession(['locale' => 'pt_BR'])
        ->post(route('accounts.store'), [])
        ->assertSessionHasErrors(['name' => 'O campo nome é obrigatório.']);
});

it('has a Portuguese translation for every string used by the app', function () {
    $translations = json_decode(file_get_contents(lang_path('pt_BR.json')), true);

    $paths = array_merge(
        glob(app_path('{Enums,Services,Http/Controllers,Http/Requests}/*.php'), GLOB_BRACE),
        glob(resource_path('views/{accounts,categories,transactions}/*.blade.php'), GLOB_BRACE),
        [resource_path('views/dashboard.blade.php'), resource_path('views/welcome.blade.php'), resource_path('views/layouts/navigation.blade.php')],
    );

    $keys = [];
    foreach ($paths as $path) {
        preg_match_all("/__\('((?:[^'\\\\]|\\\\.)*)'\)/", file_get_contents($path), $matches);
        foreach ($matches[1] as $key) {
            $keys[] = stripslashes($key);
        }
    }

    $seeded = (new ReflectionClass(DatabaseSeeder::class))->getConstant('EXPENSES');
    foreach ($seeded as $category => $descriptions) {
        array_push($keys, $category, ...$descriptions);
    }

    $missing = array_values(array_diff(array_unique($keys), array_keys($translations)));

    expect($missing)->toBe([]);
});
