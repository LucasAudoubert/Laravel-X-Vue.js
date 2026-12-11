<?php

use App\Models\ApiKey;
use App\Models\Playlist;
use App\Models\Track;
use App\Models\User;
use Illuminate\Support\Str;

test('api playlists endpoint returns 401 when x-api-key header is missing', function () {
    $this->getJson('/api/playlists')
        ->assertUnauthorized()
        ->assertJson(['message' => 'API key is missing.']);
});

test('api playlists endpoint returns 401 when x-api-key is invalid', function () {
    ApiKey::factory()->withPlainKey('kool_valid_secret_key')->create();

    $this->withHeader('x-api-key', 'kool_wrong_key')
        ->getJson('/api/playlists')
        ->assertUnauthorized()
        ->assertJson(['message' => 'Invalid API key.']);
});

test('api playlists endpoint returns only the api key owners playlists with their tracks', function () {
    $owner = User::factory()->create();
    $otherUser = User::factory()->create();

    $plainKey = 'kool_my_super_secret_api_key_1234567890';
    ApiKey::factory()->for($owner)->withPlainKey($plainKey)->create();

    $track1 = Track::factory()->create(['title' => 'Song One', 'artist' => 'Artist A']);
    $track2 = Track::factory()->create(['title' => 'Song Two', 'artist' => 'Artist B']);

    $ownerPlaylist = Playlist::create([
        'uuid' => 'ply-'.Str::uuid(),
        'user_id' => $owner->id,
        'title' => 'Rock Classics',
    ]);
    $ownerPlaylist->tracks()->attach([$track1->id, $track2->id]);

    $otherPlaylist = Playlist::create([
        'uuid' => 'ply-'.Str::uuid(),
        'user_id' => $otherUser->id,
        'title' => 'Other User Playlist',
    ]);
    $otherPlaylist->tracks()->attach([$track1->id]);

    $this->withHeader('x-api-key', $plainKey)
        ->getJson('/api/playlists')
        ->assertOk()
        ->assertJsonCount(1, 'data')
        ->assertJsonPath('data.0.uuid', $ownerPlaylist->uuid)
        ->assertJsonPath('data.0.title', 'Rock Classics')
        ->assertJsonCount(2, 'data.0.tracks')
        ->assertJsonFragment(['uuid' => $track1->uuid, 'title' => 'Song One'])
        ->assertJsonFragment(['uuid' => $track2->uuid, 'title' => 'Song Two']);
});
