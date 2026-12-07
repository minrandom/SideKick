<?php

it('shows the public invoice landing page to guests', function (): void {
    $this->withoutVite();

    $this->get('/')
        ->assertOk()
        ->assertViewIs('landing')
        ->assertSee('Buat invoice untuk proyek freelance')
        ->assertSeeText('Daftar Gratis')
        ->assertSee('href="' . url('/register') . '"', false)
        ->assertSeeText('Masuk')
        ->assertSee('href="' . url('/login') . '"', false)
        ->assertSeeText('1 invoice per bulan')
        ->assertSeeText('Rp49.000/bulan');
});
