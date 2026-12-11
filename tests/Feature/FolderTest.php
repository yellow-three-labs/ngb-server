<?php

use App\Models\Folder;
use App\Models\User;

function apiHeadersFor(User $user): array
{
    return ['Authorization' => 'Bearer '.$user->createToken('test')->plainTextToken];
}

test('authenticated users can create folders', function () {
    $user = User::factory()->create();

    $response = $this
        ->withHeaders(apiHeadersFor($user))
        ->postJson('/api/v1/folders', ['name' => 'Work']);

    $response->assertCreated()
        ->assertJsonPath('data.name', 'Work');

    $this->assertDatabaseHas('folders', [
        'user_id' => $user->id,
        'name' => 'Work',
    ]);
});

test('authenticated users can read folders', function () {
    $user = User::factory()->create();
    $folder = Folder::factory()->create(['user_id' => $user->id, 'name' => 'Reading List']);

    $response = $this
        ->withHeaders(apiHeadersFor($user))
        ->getJson("/api/v1/folders/{$folder->id}");

    $response->assertOk()
        ->assertJsonPath('data.id', $folder->id)
        ->assertJsonPath('data.name', 'Reading List');
});

test('authenticated users can update folders', function () {
    $user = User::factory()->create();
    $folder = Folder::factory()->create(['user_id' => $user->id, 'name' => 'Old name']);

    $response = $this
        ->withHeaders(apiHeadersFor($user))
        ->putJson("/api/v1/folders/{$folder->id}", ['name' => 'New name']);

    $response->assertOk()
        ->assertJsonPath('data.id', $folder->id)
        ->assertJsonPath('data.name', 'New name');

    $this->assertDatabaseHas('folders', [
        'id' => $folder->id,
        'user_id' => $user->id,
        'name' => 'New name',
    ]);
});

test('authenticated users can delete folders', function () {
    $user = User::factory()->create();
    $folder = Folder::factory()->create(['user_id' => $user->id]);

    $response = $this
        ->withHeaders(apiHeadersFor($user))
        ->deleteJson("/api/v1/folders/{$folder->id}");

    $response->assertNoContent();
    $this->assertDatabaseMissing('folders', ['id' => $folder->id]);
});

test('users cannot read another users folder', function () {
    $user = User::factory()->create();
    $otherUser = User::factory()->create();
    $folder = Folder::factory()->create(['user_id' => $otherUser->id]);

    $response = $this
        ->withHeaders(apiHeadersFor($user))
        ->getJson("/api/v1/folders/{$folder->id}");

    $response->assertNotFound();
});

test('authenticated users can create folders from the dashboard', function () {
    $user = User::factory()->create();

    $response = $this
        ->actingAs($user)
        ->post(route('folders.store'), ['name' => 'Dashboard Folder']);

    $response->assertRedirect(route('dashboard'))
        ->assertSessionHas('success', __('Folder created successfully.'));

    $this->assertDatabaseHas('folders', [
        'user_id' => $user->id,
        'name' => 'Dashboard Folder',
    ]);
});
