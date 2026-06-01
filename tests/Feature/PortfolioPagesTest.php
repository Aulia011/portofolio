<?php

/**
 * Smoke test: semua halaman portofolio dapat diakses (status 200).
 */
test('halaman home menampilkan nama pemilik portofolio', function () {
    $this->get(route('home'))
        ->assertSuccessful()
        ->assertSee('Muhammad Aulia', false);
});

test('semua halaman portofolio dapat diakses', function (string $routeName) {
    $this->get(route($routeName))->assertSuccessful();
})->with([
    'home',
    'about',
    'skills',
    'projects',
    'contact',
]);
