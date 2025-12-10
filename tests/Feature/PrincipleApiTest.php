<?php

namespace Tests\Feature;

use App\Models\Principle;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PrincipleApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_index_returns_sorted_data(): void
    {
        Principle::factory()->create(['title' => 'Second', 'sort_order' => 2]);
        Principle::factory()->create(['title' => 'First', 'sort_order' => 1]);

        $response = $this->getJson('/api/principles');

        $response->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.0.title', 'First')
            ->assertJsonPath('data.1.title', 'Second');
    }

    public function test_store_creates_principle_with_validation(): void
    {
        $payload = [
            'title' => 'Integrity First',
            'image_url' => 'https://example.com/image.png',
            'description' => 'Test description',
            'icon_svg' => '<svg></svg>',
            'is_active' => true,
            'sort_order' => 5,
        ];

        $response = $this->postJson('/api/principles', $payload);

        $response->assertCreated()
            ->assertJsonPath('data.title', 'Integrity First');

        $this->assertDatabaseHas('principles', [
            'title' => 'Integrity First',
            'sort_order' => 5,
        ]);
    }

    public function test_title_must_be_unique_on_store(): void
    {
        Principle::factory()->create(['title' => 'Integrity']);

        $response = $this->postJson('/api/principles', [
            'title' => 'Integrity',
            'image_url' => 'https://example.com/image.png',
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['title']);
    }

    public function test_update_modifies_record(): void
    {
        $principle = Principle::factory()->create(['title' => 'Old']);

        $response = $this->putJson("/api/principles/{$principle->id}", [
            'title' => 'New',
            'is_active' => false,
        ]);

        $response->assertOk()
            ->assertJsonPath('data.title', 'New')
            ->assertJsonPath('data.is_active', false);
    }

    public function test_destroy_removes_record(): void
    {
        $principle = Principle::factory()->create();

        $response = $this->deleteJson("/api/principles/{$principle->id}");

        $response->assertOk();
        $this->assertDatabaseMissing('principles', ['id' => $principle->id]);
    }
}

