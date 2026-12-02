<?php

declare(strict_types=1);

use Illuminate\Support\Str;
use Modules\TechPlanner\Tests\TestCase;

uses(TestCase::class);

/*
 * La 404 del tema Two includeva `cms::components.head` senza le variabili del componente Head
 * (`pubTheme`, `panelAssets`): ogni pagina inesistente del sito rispondeva 500 invece di 404.
 */
it('answers 404, not 500, for a page that does not exist', function (): void {
    $this->get('/it/pagina-che-non-esiste-'.uniqid())
        ->assertNotFound();
});

it('keeps the not found page out of search results and offers a way out', function (): void {
    $response = $this->get('/it/pagina-che-non-esiste-'.uniqid());

    $response->assertNotFound()
        ->assertSee('noindex, follow', false)
        ->assertSee('id="main-content"', false)
        ->assertDontSee('rel="canonical"', false)
        ->assertDontSee('rel="alternate"', false);

    // solo il corpo della 404: header e footer hanno link uguali che nasconderebbero la loro assenza
    $main = Str::between((string) $response->getContent(), 'id="main-content"', '</main>');

    expect($main)
        ->toContain('href="'.route('home').'"')
        ->toContain('href="'.route('container0.index', ['container0' => 'services']).'"')
        ->toContain('href="'.route('container0.index', ['container0' => 'contacts']).'"');
});
