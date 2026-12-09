<?php

use App\Models\Track;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

function adminUser(): User
{
    return User::factory()->create(['is_admin' => true]);
}

test('a track can be added with its files', function () {
    Storage::fake();

    $response = $this->actingAs(adminUser())->post(route('tracks.store'), [
        'title' => 'Mon titre',
        'artist' => 'Mon artiste',
        'music' => UploadedFile::fake()->create('test.mp3', 100, 'audio/mpeg'),
        'image' => UploadedFile::fake()->create('test.jpg', 10, 'image/jpeg'),
        'display' => true,
    ]);

    $response->assertRedirect(route('tracks.index'))
        ->assertSessionHas('flash.banner', 'Musique ajoutée.');

    $track = Track::sole();

    expect($track->title)->toBe('Mon titre');
    Storage::assertExists([$track->music, $track->image]);
});

test('a track cannot be added without a title and a music file', function () {
    $response = $this->actingAs(adminUser())->post(route('tracks.store'), [
        'artist' => 'Mon artiste',
        'display' => true,
    ]);

    $response->assertSessionHasErrors(['title', 'music']);
    $this->assertDatabaseCount('tracks', 0);
});

test('a track can be updated through its uuid', function () {
    $track = Track::factory()->create(['display' => true]);

    $response = $this->actingAs(adminUser())->put(route('tracks.update', $track->uuid), [
        'title' => 'Nouveau titre',
        'artist' => 'Nouvel artiste',
        'display' => false,
    ]);

    $response->assertRedirect(route('tracks.index'))
        ->assertSessionHas('flash.banner', 'Musique modifiée.');

    $this->assertDatabaseHas('tracks', [
        'id' => $track->id,
        'title' => 'Nouveau titre',
        'artist' => 'Nouvel artiste',
        'display' => false,
    ]);
});

test('a track keeps its title when the update has none', function () {
    $track = Track::factory()->create(['title' => 'Titre initial']);

    $response = $this->actingAs(adminUser())->put(route('tracks.update', $track->uuid), [
        'title' => '',
        'artist' => 'Nouvel artiste',
        'display' => true,
    ]);

    $response->assertSessionHasErrors('title');
    expect($track->fresh()->title)->toBe('Titre initial');
});

test('a track can be deleted through its uuid', function () {
    $track = Track::factory()->create();

    $response = $this->actingAs(adminUser())->delete(route('tracks.destroy', $track->uuid));

    $response->assertRedirect(route('tracks.index'))
        ->assertSessionHas('flash.banner', 'Musique supprimée.');
    $this->assertModelMissing($track);
});

test('only an admin can manage tracks', function () {
    $track = Track::factory()->create();

    $this->delete(route('tracks.destroy', $track->uuid))->assertForbidden();
    $this->actingAs(User::factory()->create())
        ->delete(route('tracks.destroy', $track->uuid))
        ->assertForbidden();

    $this->assertModelExists($track);
});
