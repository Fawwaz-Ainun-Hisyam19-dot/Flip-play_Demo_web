<?php

namespace Tests\Feature;

use App\Models\Media;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class FlipPlayModul5Test extends TestCase
{
    use RefreshDatabase;

    protected bool $seed = true;

    public function test_register_creates_user_with_default_role_user_even_if_role_injected(): void
    {
        $response = $this->postJson('/api/auth/register', [
            'name'                  => 'Pengguna Baru',
            'email'                 => 'baru@flipplay.id',
            'password'              => 'secret123',
            'password_confirmation' => 'secret123',
            'role'                  => 'creator', // Coba inject role creator
        ]);

        $response->assertStatus(201)
                 ->assertJsonPath('data.email', 'baru@flipplay.id')
                 ->assertJsonPath('data.role', 'user');

        $this->assertDatabaseHas('users', [
            'email' => 'baru@flipplay.id',
            'role'  => 'user',
        ]);
    }

    public function test_login_returns_jwt_token_and_me_works_and_logout_invalidates_token(): void
    {
        $loginRes = $this->postJson('/api/auth/login', [
            'email'    => 'vip_user@flipplay.id',
            'password' => 'password123',
        ]);

        $loginRes->assertStatus(200)
                 ->assertJsonStructure(['access_token', 'token_type', 'expires_in', 'user']);

        $token = $loginRes->json('access_token');

        // Akses /api/auth/me dengan token valid
        $meRes = $this->withHeader('Authorization', "Bearer {$token}")
                      ->getJson('/api/auth/me');

        $meRes->assertStatus(200)
              ->assertJsonPath('data.email', 'vip_user@flipplay.id');

        // Logout -> token masuk blacklist
        $logoutRes = $this->withHeader('Authorization', "Bearer {$token}")
                          ->postJson('/api/auth/logout');

        $logoutRes->assertStatus(200);

        // Token yang sudah di-logout tidak bisa dipakai lagi
        $afterLogout = $this->withHeader('Authorization', "Bearer {$token}")
                            ->getJson('/api/auth/me');

        $afterLogout->assertStatus(401);
    }

    public function test_protected_route_without_token_is_rejected_401(): void
    {
        $this->getJson('/api/auth/me')->assertStatus(401);
        $this->getJson('/api/creator/media')->assertStatus(401);
        $this->postJson('/api/creator/media', ['title' => 'Test'])->assertStatus(401);
    }

    public function test_role_user_is_forbidden_from_creator_studio_403(): void
    {
        $user = User::where('role', 'user')->first();
        $token = auth('api')->login($user);

        $this->withHeader('Authorization', "Bearer {$token}")
             ->getJson('/api/creator/media')
             ->assertStatus(403);

        $this->withHeader('Authorization', "Bearer {$token}")
             ->postJson('/api/creator/media', [
                 'title' => 'Ilegal Konten',
                 'type'  => 'anime',
                 'genre' => 'Action',
             ])
             ->assertStatus(403);
    }

    public function test_creator_can_crud_creator_studio_with_thumbnail_upload(): void
    {
        Storage::fake('public');

        $creator = User::where('role', 'creator')->first();
        $this->assertNotNull($creator, 'Akun creator dari seeder harus tersedia.');

        $token = auth('api')->login($creator);
        $file  = UploadedFile::fake()->image('cover_anime.jpg', 600, 800);

        // 1. Store dengan file upload
        $createRes = $this->withHeader('Authorization', "Bearer {$token}")
                          ->post('/api/creator/media', [
                              'title'        => 'Jujutsu Kaisen: Shinjuku',
                              'type'         => 'anime',
                              'genre'        => 'Action, Supernatural',
                              'creator'      => 'MAPPA',
                              'release_year' => 2025,
                              'thumbnail'    => $file,
                          ], ['Accept' => 'application/json']);

        $createRes->assertStatus(201)
                  ->assertJsonPath('data.title', 'Jujutsu Kaisen: Shinjuku')
                  ->assertJsonPath('data.creator_id', $creator->id);

        $mediaId       = $createRes->json('data.id');
        $thumbnailPath = $createRes->json('data.thumbnail');
        $thumbnailUrl  = $createRes->json('data.thumbnail_url');

        $this->assertNotNull($thumbnailPath);
        $this->assertStringContainsString('/storage/' . $thumbnailPath, $thumbnailUrl);
        Storage::disk('public')->assertExists($thumbnailPath);

        // 2. Show detail di Creator Studio
        $this->withHeader('Authorization', "Bearer {$token}")
             ->getJson("/api/creator/media/{$mediaId}")
             ->assertStatus(200)
             ->assertJsonPath('data.id', $mediaId);

        // 3. Update konten
        $this->withHeader('Authorization', "Bearer {$token}")
             ->patchJson("/api/creator/media/{$mediaId}", [
                 'genre' => 'Action, Dark Fantasy',
             ])
             ->assertStatus(200)
             ->assertJsonPath('data.genre', 'Action, Dark Fantasy');

        // 4. Delete konten sekaligus menghapus file thumbnail dari storage public
        $this->withHeader('Authorization', "Bearer {$token}")
             ->deleteJson("/api/creator/media/{$mediaId}")
             ->assertStatus(200);

        Storage::disk('public')->assertMissing($thumbnailPath);
        $this->assertDatabaseMissing('media', ['id' => $mediaId]);
    }

    public function test_file_upload_validation_rejects_invalid_file_type(): void
    {
        Storage::fake('public');

        $creator = User::where('role', 'creator')->first();
        $token   = auth('api')->login($creator);
        $badFile = UploadedFile::fake()->create('document.pdf', 100, 'application/pdf');

        $res = $this->withHeader('Authorization', "Bearer {$token}")
                    ->post('/api/creator/media', [
                        'title'     => 'Konten File Salah',
                        'type'      => 'manga',
                        'genre'     => 'Drama',
                        'thumbnail' => $badFile,
                    ], ['Accept' => 'application/json']);

        $res->assertStatus(422)
            ->assertJsonValidationErrors(['thumbnail']);
    }
}
