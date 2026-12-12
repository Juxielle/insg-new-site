<?php

namespace Tests\Feature;

use App\Models\Formation;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class SchoolBackOfficeTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_publishes_announcements_and_imports_private_results(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $this->actingAs($admin)->get(route('admin.concours.index'))->assertOk()->assertSee('Fichier CSV confidentiel');

        $data = ['title' => 'Nouvelle session de test', 'type' => 'Concours', 'description' => 'Conditions du concours.'];
        $this->post(route('admin.concours.annonces.store'), $data)->assertRedirect(route('admin.concours.index'));
        $this->get(route('concours.annonces'))->assertDontSee($data['title']);
        $id = DB::table('annonces_concours')->where('title', $data['title'])->value('id');
        $this->put(route('admin.concours.annonces.update', $id), $data + ['published_at' => today()->toDateString()])
            ->assertRedirect(route('admin.concours.index'));
        $this->get(route('concours.annonces'))->assertSee($data['title']);

        $csv = UploadedFile::fake()->createWithContent('resultats.csv', "matricule,code_confidentiel,tour_1,tour_2\nABC-01,TestCode99,Admissible,Admis\n");
        $this->post(route('admin.concours.import'), ['csv' => $csv])->assertSessionHasNoErrors();
        $this->assertDatabaseHas('resultats_concours', ['matricule' => 'ABC-01', 'tour_2' => 'Admis']);
    }

    public function test_application_can_be_submitted_and_accessed_only_by_an_admin(): void
    {
        $this->seed(DatabaseSeeder::class);
        $formation = Formation::active()->firstOrFail();
        $this->get(route('candidature.create'))->assertOk()->assertSee($formation->title);

        $pdf = UploadedFile::fake()->createWithContent('dossier.pdf', "%PDF-1.7\n%%EOF\n");
        $this->post(route('candidature.store'), [
            'name' => 'Candidat Test', 'email' => 'test@example.org',
            'formation_id' => $formation->id, 'document' => $pdf,
        ])->assertSessionHasNoErrors()->assertRedirect(route('candidature.create'));
        $id = DB::table('candidatures')->value('id');
        $this->get(route('admin.candidatures.download', $id))->assertRedirect(route('admin.login'));

        $this->actingAs(User::factory()->create())->get(route('admin.candidatures.download', $id))->assertForbidden();
        $this->get(route('admin.concours.index'))->assertForbidden();

        $this->actingAs(User::factory()->create(['is_admin' => true]));
        $this->get(route('admin.candidatures.index'))->assertOk()->assertSee('Candidat Test');
        $this->get(route('admin.candidatures.download', $id))->assertOk()->assertHeader('Content-Type', 'application/pdf');
        $this->patch(route('admin.candidatures.update', $id), ['status' => 'traite'])->assertRedirect();
        $this->assertDatabaseHas('candidatures', ['id' => $id, 'status' => 'traite']);
    }
}
