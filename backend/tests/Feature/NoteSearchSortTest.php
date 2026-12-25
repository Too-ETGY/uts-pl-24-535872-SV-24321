<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Note;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NoteSearchSortTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_search_notes_by_keyword()
    {
        $user = User::factory()->create();
        
        Note::factory()->create([
            'user_id' => $user->id,
            'title' => 'Laravel Testing',
            'content' => 'Learn Pest and PHPUnit'
        ]);

        Note::factory()->create([
            'user_id' => $user->id,
            'title' => 'Vue Frontend',
            'content' => 'Component composition API'
        ]);

        $response = $this->actingAs($user, 'sanctum')->getJson('/api/notes?search=Laravel');

        $response->assertStatus(200)
                 ->assertJsonCount(1)
                 ->assertJsonFragment(['title' => 'Laravel Testing']);
    }

    public function test_can_sort_notes_latest_and_oldest()
    {
        $user = User::factory()->create();
        
        $note1 = Note::factory()->create([
            'user_id' => $user->id,
            'title' => 'First Note',
            'created_at' => now()->subDays(2)
        ]);

        $note2 = Note::factory()->create([
            'user_id' => $user->id,
            'title' => 'Second Note',
            'created_at' => now()
        ]);

        // Test sort=oldest
        $responseOldest = $this->actingAs($user, 'sanctum')->getJson('/api/notes?sort=oldest');
        $responseOldest->assertStatus(200);
        $dataOldest = $responseOldest->json();
        $this->assertEquals('First Note', $dataOldest[0]['title']);

        // Test sort=latest
        $responseLatest = $this->actingAs($user, 'sanctum')->getJson('/api/notes?sort=latest');
        $responseLatest->assertStatus(200);
        $dataLatest = $responseLatest->json();
        $this->assertEquals('Second Note', $dataLatest[0]['title']);
    }
}
