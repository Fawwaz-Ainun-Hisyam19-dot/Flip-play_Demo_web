<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\Media;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

class FlipPlayApiTest extends TestCase
{
    use RefreshDatabase;

    protected bool $seed = true;

    private function actingAsCreatorHeaders(): array
    {
        $creator = User::where('role', 'creator')->first();
        $token   = auth('api')->login($creator);

        return ['Authorization' => "Bearer {$token}"];
    }

    private function actingAsUserHeaders(): array
    {
        $user  = User::where('role', 'user')->first();
        $token = auth('api')->login($user);

        return ['Authorization' => "Bearer {$token}"];
    }

    public function test_get_media_list_and_search_by_title(): void
    {
        $response = $this->getJson('/api/media?title=Hutan');

        $response->assertStatus(200)
                 ->assertJsonStructure([
                     'data' => [
                         '*' => ['id', 'title', 'type', 'genre', 'creator', 'release_year']
                     ]
                 ]);
    }

    public function test_filter_media_by_type(): void
    {
        $response = $this->getJson('/api/media?type=manga');

        $response->assertStatus(200);
        $data = $response->json('data');
        $this->assertNotEmpty($data);
        foreach ($data as $item) {
            $this->assertEquals('manga', $item['type']);
        }
    }

    public function test_store_new_media_success(): void
    {
        $payload = [
            'title'        => 'Solo Leveling: Arise',
            'type'         => 'anime',
            'genre'        => 'Action, Fantasy',
            'creator'      => 'A-1 Pictures',
            'release_year' => 2024,
            'description'  => 'Perjalanan Sung Jin-woo dari hunter terlemah menjadi hunter bayangan terkuat di dunia.',
        ];

        $response = $this->withHeaders($this->actingAsCreatorHeaders())
                         ->postJson('/api/media', $payload);

        $response->assertStatus(201)
                 ->assertJsonPath('data.title', 'Solo Leveling: Arise')
                 ->assertJsonPath('data.type', 'anime');

        $this->assertDatabaseHas('media', [
            'title' => 'Solo Leveling: Arise'
        ]);
    }

    public function test_store_media_validation_failure_empty_title(): void
    {
        $payload = [
            'title' => '',
            'type'  => 'invalid_type',
            'genre' => '',
        ];

        $response = $this->withHeaders($this->actingAsCreatorHeaders())
                         ->postJson('/api/media', $payload);

        $response->assertStatus(422)
                 ->assertJsonValidationErrors(['title', 'type', 'genre']);
    }

    public function test_store_media_validation_duplicate_title(): void
    {
        $payload = [
            'title' => 'Hutan Cahaya',
            'type'  => 'anime',
            'genre' => 'Fantasi',
        ];

        $response = $this->withHeaders($this->actingAsCreatorHeaders())
                         ->postJson('/api/media', $payload);

        $response->assertStatus(422)
                 ->assertJsonValidationErrors(['title']);
    }

    public function test_show_media_with_collectors(): void
    {
        $media = Media::where('title', 'Hutan Cahaya')->first();

        $response = $this->getJson("/api/media/{$media->id}");

        $response->assertStatus(200)
                 ->assertJsonPath('data.id', $media->id)
                 ->assertJsonStructure([
                     'data' => [
                         'id', 'title', 'type', 'collected_by_users'
                     ]
                 ]);
    }

    public function test_update_media_success(): void
    {
        $media = Media::first();

        $response = $this->withHeaders($this->actingAsCreatorHeaders())
                         ->patchJson("/api/media/{$media->id}", [
                             'description' => 'Deskripsi berhasil diperbarui via PATCH API.',
                         ]);

        $response->assertStatus(200)
                 ->assertJsonPath('data.description', 'Deskripsi berhasil diperbarui via PATCH API.');
    }

    public function test_add_media_to_user_collection_success(): void
    {
        $user = User::where('role', 'user')->first();
        $uncollectedMedia = Media::whereDoesntHave('users', function ($q) use ($user) {
            $q->where('user_id', $user->id);
        })->first();

        $response = $this->withHeaders($this->actingAsUserHeaders())
                         ->postJson("/api/users/{$user->id}/collections", [
                             'media_id' => $uncollectedMedia->id,
                             'status'   => 'watching',
                         ]);

        $response->assertStatus(201)
                 ->assertJsonPath('status', 'success');

        $this->assertDatabaseHas('media_user', [
            'user_id'  => $user->id,
            'media_id' => $uncollectedMedia->id,
        ]);
    }

    public function test_add_duplicate_media_to_collection_conflict(): void
    {
        $user = User::where('role', 'user')->first();
        $collectedMedia = $user->media()->first();

        $response = $this->withHeaders($this->actingAsUserHeaders())
                         ->postJson("/api/users/{$user->id}/collections", [
                             'media_id' => $collectedMedia->id,
                             'status'   => 'watching',
                         ]);

        $response->assertStatus(409)
                 ->assertJsonPath('status', 'error');
    }

    public function test_get_user_collection(): void
    {
        $user = User::where('role', 'user')->first();

        $response = $this->withHeaders($this->actingAsUserHeaders())
                         ->getJson("/api/users/{$user->id}/collections");

        $response->assertStatus(200)
                 ->assertJsonStructure([
                     'data' => [
                         'id', 'name', 'email', 'media_collection'
                     ]
                 ]);
    }

    public function test_remove_media_from_collection_success(): void
    {
        $user  = User::where('role', 'user')->first();
        $media = $user->media()->first();

        $response = $this->withHeaders($this->actingAsUserHeaders())
                         ->deleteJson("/api/users/{$user->id}/collections/{$media->id}");

        $response->assertStatus(200)
                 ->assertJsonPath('status', 'success');

        $this->assertDatabaseMissing('media_user', [
            'user_id'  => $user->id,
            'media_id' => $media->id,
        ]);
    }

    public function test_delete_media_success(): void
    {
        $media = Media::create([
            'title' => 'Temporary Media to Delete',
            'type'  => 'anime',
            'genre' => 'Comedy',
        ]);

        $response = $this->withHeaders($this->actingAsCreatorHeaders())
                         ->deleteJson("/api/media/{$media->id}");

        $response->assertStatus(200)
                 ->assertJsonPath('status', 'success');

        $this->assertDatabaseMissing('media', [
            'id' => $media->id,
        ]);
    }
}
