<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('concours:importer-resultats {fichier : CSV UTF-8 privé}', function () {
    $path = $this->argument('fichier');
    $stream = is_file($path) && is_readable($path) ? fopen($path, 'rb') : false;
    if ($stream === false) {
        $this->error('Le fichier CSV est illisible.');

        return 1;
    }

    try {
        $columns = ['matricule', 'code_confidentiel', 'tour_1', 'tour_2'];
        $header = fgetcsv($stream, 0, ',', '"', '');
        if ($header) {
            $header[0] = Str::replaceStart("\xEF\xBB\xBF", '', $header[0]);
        }
        if ($header !== $columns) {
            $this->error('Colonnes attendues : '.implode(',', $columns));

            return 1;
        }

        $rows = [];
        $line = 1;
        while (($values = fgetcsv($stream, 0, ',', '"', '')) !== false) {
            $line++;
            if (count($values) !== count($columns)) {
                $this->error("Colonnes invalides à la ligne {$line}.");

                return 1;
            }

            $row = array_combine($columns, array_map(fn ($value) => trim((string) $value), $values));
            $row['matricule'] = Str::upper($row['matricule']);
            $validator = Validator::make($row, [
                'matricule' => ['required', 'string', 'max:50'],
                'code_confidentiel' => ['required', 'string', 'min:8', 'max:72', 'alpha_num:ascii'],
                'tour_1' => ['required_without:tour_2', 'nullable', 'string', 'max:255'],
                'tour_2' => ['required_without:tour_1', 'nullable', 'string', 'max:255'],
            ]);
            if ($validator->fails() || isset($rows[$row['matricule']])) {
                $this->error("Résultat invalide ou matricule en double à la ligne {$line}.");

                return 1;
            }

            $rows[$row['matricule']] = [
                'matricule' => $row['matricule'],
                'code_hash' => Hash::driver('bcrypt')->make($row['code_confidentiel']),
                'tour_1' => $row['tour_1'] === '' ? null : $row['tour_1'],
                'tour_2' => $row['tour_2'] === '' ? null : $row['tour_2'],
            ];
        }
    } finally {
        fclose($stream);
    }

    DB::transaction(function () use ($rows) {
        foreach (array_chunk($rows, 100) as $chunk) {
            DB::table('resultats_concours')->upsert($chunk, ['matricule'], ['code_hash', 'tour_1', 'tour_2']);
        }
    });

    $this->info(count($rows).' résultat(s) importé(s).');

    return 0;
})->purpose('Importer les résultats de la session de juin 2026 depuis un CSV privé');
