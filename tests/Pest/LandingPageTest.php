<?php

use Tests\TestCase;

uses(TestCase::class);

it('serves the built public landing page to guests', function (): void {
    $this->get('/')
        ->assertOk()
        ->assertViewIs('landing')
        ->assertSeeText('Buat invoice untuk proyek freelance')
        ->assertSeeText('Daftar Gratis')
        ->assertSeeText('Masuk')
        ->assertSeeText('1 invoice per bulan')
        ->assertSeeText('Rp49.000/bulan')
        ->assertSee('href="' . url('/register') . '"', false)
        ->assertSee('href="' . url('/login') . '"', false)
        ->assertSee('/build/assets/');
});
