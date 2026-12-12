<?php

use App\Support\ContestResultImport;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('concours:importer-resultats {fichier : CSV UTF-8 privé}', function () {
    try {
        $count = app(ContestResultImport::class)->import($this->argument('fichier'));
    } catch (InvalidArgumentException $exception) {
        $this->error($exception->getMessage());

        return 1;
    }

    $this->info($count.' résultat(s) importé(s).');

    return 0;
})->purpose('Importer les résultats de la session de juin 2026 depuis un CSV privé');
