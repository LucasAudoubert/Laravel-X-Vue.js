<?php

use App\Models\Playlist;
use App\Models\Track;
use App\Models\User;
use Illuminate\Support\Str;
use Inertia\Testing\AssertableInertia as Assert;

test('guests are redirected to login for playlists', function () {
    $this->get(route('playlists.index'))->assertRedirect(route('login'));
    $this->post(route('playlists.store'), [])->assertRedirect(route('login'));
});

test('public tracks index only displays visible tracks', function () {
    $visibleTrack = Track::factory()->create(['display' => true]);
    $hiddenTrack = Track::factory()->create(['display' => false]);

    $this->get(route('tracks.index'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Tracks/Index')
            ->has('tracks', 1)
            ->where('tracks.0.uuid', $visibleTrack->uuid)
        );

    expect($hiddenTrack->display)->toBeFalse();
});

test('a user can view their playlists and create page with visible tracks', function () {
    $user = User::factory()->create();
    $visibleTrack = Track::factory()->create(['display' => true]);
    Track::factory()->create(['display' => false]);

    $this->actingAs($user)
        ->get(route('playlists.index'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page->component('Playlists/Index'));

    $this->actingAs($user)
        ->get(route('playlists.create'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Playlists/Create')
            ->has('tracks', 1)
            ->where('tracks.0.uuid', $visibleTrack->uuid)
        );
});

test('a user can create a playlist with visible tracks', function () {
    $user = User::factory()->create();
    $tracks = Track::factory(2)->create(['display' => true]);

    $response = $this->actingAs($user)->post(route('playlists.store'), [
        'title' => 'Ma playlist',
        'tracks' => $tracks->pluck('uuid')->all(),
    ]);

    $response->assertRedirect(route('playlists.index'));

    $playlist = Playlist::sole();

    expect($playlist->title)->toBe('Ma playlist');
    expect($playlist->user_id)->toBe($user->id);
    expect($playlist->tracks()->count())->toBe(2);
});

test('a playlist cannot be created with hidden or nonexistent tracks', function () {
    $user = User::factory()->create();
    $hiddenTrack = Track::factory()->create(['display' => false]);

    $response = $this->actingAs($user)->post(route('playlists.store'), [
        'title' => 'Ma playlist',
        'tracks' => [$hiddenTrack->uuid],
    ]);

    $response->assertSessionHasErrors('tracks');
    $this->assertDatabaseCount('playlists', 0);
});

test('a user can edit and update their playlist through its uuid', function () {
    $user = User::factory()->create();
    $track1 = Track::factory()->create(['display' => true]);
    $track2 = Track::factory()->create(['display' => true]);

    $playlist = Playlist::create([
        'uuid' => 'ply-'.Str::uuid(),
        'user_id' => $user->id,
        'title' => 'Ancien titre',
    ]);
    $playlist->tracks()->attach($track1->id);

    $this->actingAs($user)
        ->get(route('playlists.edit', $playlist))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Playlists/Edit')
            ->where('playlist.uuid', $playlist->uuid)
            ->has('playlist.tracks', 1)
            ->has('tracks', 2)
        );

    $response = $this->actingAs($user)->put(route('playlists.update', $playlist), [
        'title' => 'Nouveau titre',
        'tracks' => [$track2->uuid],
    ]);

    $response->assertRedirect(route('playlists.index'));

    expect($playlist->fresh()->title)->toBe('Nouveau titre');
    expect($playlist->fresh()->tracks()->pluck('tracks.id')->all())->toBe([$track2->id]);
});

test('a user can delete their own playlist through its uuid', function () {
    $user = User::factory()->create();
    $track = Track::factory()->create(['display' => true]);

    $playlist = Playlist::create([
        'uuid' => 'ply-'.Str::uuid(),
        'user_id' => $user->id,
        'title' => 'À supprimer',
    ]);
    $playlist->tracks()->attach($track->id);

    $response = $this->actingAs($user)->delete(route('playlists.destroy', $playlist));

    $response->assertRedirect(route('playlists.index'));
    $this->assertModelMissing($playlist);
});

test('a user cannot edit update or delete another users playlist', function () {
    $owner = User::factory()->create();
    $otherUser = User::factory()->create();
    $track = Track::factory()->create(['display' => true]);

    $playlist = Playlist::create([
        'uuid' => 'ply-'.Str::uuid(),
        'user_id' => $owner->id,
        'title' => 'Privée',
    ]);

    $this->actingAs($otherUser)->get(route('playlists.edit', $playlist))->assertForbidden();
    $this->actingAs($otherUser)->put(route('playlists.update', $playlist), [
        'title' => 'Hack',
        'tracks' => [$track->uuid],
    ])->assertForbidden();
    $this->actingAs($otherUser)->delete(route('playlists.destroy', $playlist))->assertForbidden();

    $this->assertModelExists($playlist);
});
