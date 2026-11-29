<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class ContestResultsTest extends TestCase
{
    use RefreshDatabase;

    public function test_candidates_can_consult_only_their_result_using_their_code(): void
    {
        $file = tempnam(sys_get_temp_dir(), 'insg-contest-');
        try {
            file_put_contents($file, "matricule,code_confidentiel,tour_1,tour_2\nTEST-001,Exemple297,Admissible,Admis\n");
            $this->artisan('concours:importer-resultats', ['fichier' => $file])->assertSuccessful();
        } finally {
            unlink($file);
        }

        $this->assertNotSame('Exemple297', DB::table('resultats_concours')->value('code_hash'));

        $this->get(route('concours.resultats'))
            ->assertOk()
            ->assertSee(route('concours.resultats.recherche'))
            ->assertDontSee('127.0.0.1:8000/concours');

        $this->post(route('concours.resultats.recherche'), [
            'registration_number' => 'test-001',
            'verification_code' => 'Exemple297',
        ])->assertOk()->assertSee('Admissible')->assertSee('Admis')->assertDontSee('Exemple297');

        foreach (['TEST-001', 'INCONNU'] as $matricule) {
            $this->post(route('concours.resultats.recherche'), [
                'registration_number' => $matricule,
                'verification_code' => 'Mauvais297',
            ])->assertOk()->assertSee('Aucun résultat trouvé')->assertDontSee('Admissible');
        }
    }
}
