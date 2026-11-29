<?php

namespace Tests\Feature;

use Tests\TestCase;

class ChatbotTest extends TestCase
{
    public function test_chatbot_routes_suggested_questions_and_unknown_requests(): void
    {
        $questions = [
            'Comment m’inscrire ?' => 'admissions',
            'Quelles formations proposez-vous ?' => 'formations.index',
            'Découvrir le campus' => 'campus',
            'Contacter l’INSG' => 'contact',
            'Question sans rapport' => 'contact',
        ];

        foreach ($questions as $message => $destination) {
            $this->postJson(route('chatbot.respond'), ['message' => $message])
                ->assertOk()
                ->assertJsonStructure(['answer', 'action' => ['label', 'url']])
                ->assertJsonPath('action.url', route($destination));
        }
    }

    public function test_chatbot_rejects_invalid_messages(): void
    {
        $this->postJson(route('chatbot.respond'), ['message' => str_repeat('a', 801)])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('message');
    }
}
