<?php

use App\Models\Account;
use App\Models\Category;
use App\Models\Transaction;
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

    $files = collect([app_path(), resource_path('views')])
        ->flatMap(fn (string $dir) => new RecursiveIteratorIterator(new RecursiveDirectoryIterator($dir, FilesystemIterator::SKIP_DOTS)))
        ->filter(fn (SplFileInfo $file) => str_ends_with($file->getFilename(), '.php'));

    $keys = [];
    foreach ($files as $file) {
        preg_match_all('/__\((?:\'((?:[^\'\\\\]|\\\\.)*)\'|"((?:[^"\\\\]|\\\\.)*)")\)/', file_get_contents($file->getPathname()), $matches);

        foreach (array_merge($matches[1], $matches[2]) as $key) {
            if ($key !== '' && ! preg_match('/^[a-z_]+\.[a-z_.]+$/', $key)) {
                $keys[] = stripslashes($key);
            }
        }
    }

    $seeded = (new ReflectionClass(DatabaseSeeder::class))->getConstant('EXPENSES');
    foreach ($seeded as $category => $descriptions) {
        array_push($keys, $category, ...$descriptions);
    }

    expect(array_values(array_diff(array_unique($keys), array_keys($translations))))->toBe([]);
});

it('translates seeded names when they are displayed', function () {
    config(['app.name' => 'Finance Manager']);

    $user = User::factory()->create();
    $account = Account::factory()->for($user)->create(['name' => 'Checking']);
    $category = Category::factory()->for($user)->expense()->create(['name' => 'Groceries']);
    Transaction::factory()->for($user)->create([
        'account_id' => $account->id, 'category_id' => $category->id, 'description' => 'Supermarket',
    ]);

    $this->actingAs($user)->withSession(['locale' => 'pt_BR'])->get(route('transactions.index'))
        ->assertSee('Conta corrente')->assertSee('Mercado')->assertSee('Supermercado')
        ->assertDontSee('Supermarket');

    $this->actingAs($user)->withSession(['locale' => 'pt_BR'])->get(route('transactions.index', ['page' => 1]))
        ->assertSee('Gerenciador Financeiro');
});

it('shows error pages in the chosen language', function () {
    $this->withSession(['locale' => 'pt_BR'])
        ->get('/does-not-exist')
        ->assertNotFound()
        ->assertSee('Página não encontrada');
});

it('paginates in Portuguese', function () {
    $user = User::factory()->create();
    Transaction::factory()->for($user)->count(16)->create();

    $this->actingAs($user)->withSession(['locale' => 'pt_BR'])->get(route('transactions.index'))
        ->assertSee('Mostrando')->assertSee('resultados')->assertDontSee('Showing');
});
