<?php

use App\Models\ApiKey;
use App\Models\User;
use Inertia\Testing\AssertableInertia as Assert;

test('guests are redirected to login for api keys', function () {
    $this->get(route('api-keys.index'))->assertRedirect(route('login'));
    $this->post(route('api-keys.store'), ['name' => 'Mobile'])->assertRedirect(route('login'));
});

test('a user can view their api keys and never receives the stored key hash', function () {
    $user = User::factory()->create();
    $otherUser = User::factory()->create();

    $ownKey = ApiKey::factory()->for($user)->create(['name' => 'Ma clé']);
    ApiKey::factory()->for($otherUser)->create(['name' => 'Autre clé']);

    $this->actingAs($user)
        ->get(route('api-keys.index'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('ApiKeys/Index')
            ->has('apiKeys', 1)
            ->where('apiKeys.0.uuid', $ownKey->uuid)
            ->where('apiKeys.0.name', 'Ma clé')
            ->missing('apiKeys.0.key')
        );
});

test('a user can create an api key stored hashed and flashed once in plaintext', function () {
    $user = User::factory()->create();

    $response = $this->actingAs($user)->post(route('api-keys.store'), [
        'name' => 'App Mobile',
    ]);

    $response->assertRedirect(route('api-keys.index'))
        ->assertSessionHas('newApiKey');

    $plainKey = session('newApiKey');
    $apiKey = ApiKey::sole();

    expect($plainKey)->toBeString()->toStartWith('kool_');
    expect($apiKey->name)->toBe('App Mobile');
    expect($apiKey->user_id)->toBe($user->id);
    expect($apiKey->key)->not->toBe($plainKey);
    expect($apiKey->key)->toBe(hash('sha256', $plainKey));

    $this->actingAs($user)
        ->get(route('api-keys.index'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('ApiKeys/Index')
            ->where('newApiKey', $plainKey)
        );

    $this->actingAs($user)
        ->get(route('api-keys.index'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('ApiKeys/Index')
            ->where('newApiKey', null)
        );
});

test('an api key requires a name', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->post(route('api-keys.store'), ['name' => ''])
        ->assertSessionHasErrors('name');

    $this->assertDatabaseCount('api_keys', 0);
});

test('a user can rename and delete their own api key through its uuid', function () {
    $user = User::factory()->create();
    $apiKey = ApiKey::factory()->for($user)->create(['name' => 'Ancien nom']);

    $this->actingAs($user)
        ->get(route('api-keys.edit', $apiKey))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('ApiKeys/Edit')
            ->where('apiKey.uuid', $apiKey->uuid)
            ->missing('apiKey.key')
        );

    $this->actingAs($user)
        ->put(route('api-keys.update', $apiKey), ['name' => 'Nouveau nom'])
        ->assertRedirect(route('api-keys.index'));

    expect($apiKey->fresh()->name)->toBe('Nouveau nom');

    $this->actingAs($user)
        ->delete(route('api-keys.destroy', $apiKey))
        ->assertRedirect(route('api-keys.index'));

    $this->assertModelMissing($apiKey);
});

test('a user cannot edit update or delete another users api key', function () {
    $owner = User::factory()->create();
    $otherUser = User::factory()->create();
    $apiKey = ApiKey::factory()->for($owner)->create(['name' => 'Privée']);

    $this->actingAs($otherUser)->get(route('api-keys.edit', $apiKey))->assertForbidden();
    $this->actingAs($otherUser)->put(route('api-keys.update', $apiKey), ['name' => 'Hack'])->assertForbidden();
    $this->actingAs($otherUser)->delete(route('api-keys.destroy', $apiKey))->assertForbidden();

    expect($apiKey->fresh()->name)->toBe('Privée');
});
