<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ChatbotController extends Controller
{
    public function respond(Request $request): JsonResponse
    {
        $data = $request->validate(['message' => ['required', 'string', 'max:800']]);
        $words = preg_split('/[^a-z]+/', Str::lower(Str::ascii($data['message'])), -1, PREG_SPLIT_NO_EMPTY);

        $topics = [
            [['contact', 'contacter', 'telephone', 'email', 'adresse', 'joindre', 'horaire', 'horaires'], 'Retrouvez les coordonnées de l’INSG et le formulaire de contact sur cette page.', 'Contacter l’INSG', 'contact'],
            [['admission', 'admissions', 'inscription', 'inscriptions', 'inscrire', 'candidature', 'candidater', 'concours', 'dossier', 'frais'], 'La rubrique Admissions présente les modalités de candidature et les conditions d’accès à l’INSG.', 'Voir les admissions', 'admissions'],
            [['formation', 'formations', 'filiere', 'filieres', 'bts', 'licence', 'licences', 'master', 'masters', 'diplome', 'diplomes', 'programmes'], 'L’INSG propose des BTS, des licences et des masters. Consultez le catalogue pour découvrir les filières et les parcours.', 'Voir les formations', 'formations.index'],
            [['association', 'associations', 'associative', 'club', 'clubs'], 'Découvrez la vie associative et les activités étudiantes de l’INSG.', 'Voir la vie associative', 'vie-associative'],
            [['campus', 'bibliotheque', 'infrastructures', 'locaux'], 'La rubrique Campus présente le cadre d’études et les infrastructures de l’INSG.', 'Découvrir le campus', 'campus'],
            [['incubateur', 'entrepreneuriat', 'startup'], 'Découvrez les projets et les dispositifs d’accompagnement de l’incubateur de l’INSG.', 'Découvrir l’incubateur', 'incubateur.index'],
            [['stage', 'stages', 'entreprise', 'entreprises', 'partenariat', 'partenaires'], 'La rubrique Entreprises et partenaires présente les liens de l’INSG avec le monde professionnel.', 'Voir les partenariats', 'entreprises'],
            [['agenda', 'evenement', 'evenements'], 'Consultez l’agenda pour découvrir les événements de l’INSG.', 'Voir l’agenda', 'evenements.index'],
            [['actualite', 'actualites', 'nouveautes'], 'Retrouvez les dernières publications de l’INSG dans la rubrique Actualités.', 'Voir les actualités', 'actualites.index'],
        ];

        foreach ($topics as [$keywords, $answer, $label, $destination]) {
            if (array_intersect($words, $keywords)) {
                return $this->reply($answer, $label, $destination);
            }
        }

        return $this->reply(
            'Je peux vous orienter sur les admissions, les formations, le campus et la vie étudiante. Pour une autre question, vous pouvez écrire directement à l’INSG.',
            'Contacter l’INSG',
            'contact',
        );
    }

    private function reply(string $answer, string $label, string $destination): JsonResponse
    {
        return response()->json([
            'answer' => $answer,
            'action' => ['label' => $label, 'url' => route($destination)],
        ]);
    }
}
