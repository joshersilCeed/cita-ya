<?php

use Illuminate\Foundation\Testing\RefreshDatabase;

// Migra la base de tests antes de cada prueba y la deja limpia al terminar.
// Sin esto, en cuanto la portada consulte la base de datos este test fallaría.
uses(RefreshDatabase::class);

test('the application returns a successful response', function () {
    /** @var TestCase $this */
    $response = $this->get('/');

    $response->assertStatus(200);
});
