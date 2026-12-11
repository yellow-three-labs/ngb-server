<?php

use App\Models\Bookmark;
use App\Models\Folder;
use App\Models\Tag;
use App\Models\User;

function apiHeadersFor(User $user): array
{
    return ['Authorization' => 'Bearer '.$user->createToken('test')->plainTextToken];
}

test('authenticated users can create bookmarks', function () {
    $user = User::factory()->create();
    $folder = Folder::factory()->create(['user_id' => $user->id]);
    $tag = Tag::factory()->create(['user_id' => $user->id]);

    $response = $this
        ->withHeaders(apiHeadersFor($user))
        ->postJson('/api/v1/bookmarks', [
            'title' => 'Laravel Docs',
            'url' => 'https://laravel.com/docs',
            'description' => 'Official documentation',
            'folder_id' => $folder->id,
            'tags' => [$tag->id],
        ]);

    $response->assertCreated()
        ->assertJsonPath('data.title', 'Laravel Docs')
        ->assertJsonPath('data.folder.id', $folder->id)
        ->assertJsonPath('data.tags.0.id', $tag->id);

    $this->assertDatabaseHas('bookmarks', [
        'user_id' => $user->id,
        'title' => 'Laravel Docs',
        'folder_id' => $folder->id,
    ]);

    $this->assertDatabaseHas('bookmark_tag', [
        'bookmark_id' => $response->json('data.id'),
        'tag_id' => $tag->id,
    ]);
});

test('authenticated users can read a bookmark', function () {
    $user = User::factory()->create();
    $bookmark = Bookmark::factory()->create(['user_id' => $user->id, 'title' => 'Read me']);

    $response = $this
        ->withHeaders(apiHeadersFor($user))
        ->getJson("/api/v1/bookmarks/{$bookmark->id}");

    $response->assertOk()
        ->assertJsonPath('data.id', $bookmark->id)
        ->assertJsonPath('data.title', 'Read me');
});

test('authenticated users can update a bookmark', function () {
    $user = User::factory()->create();
    $folder = Folder::factory()->create(['user_id' => $user->id]);
    $tag = Tag::factory()->create(['user_id' => $user->id]);
    $bookmark = Bookmark::factory()->create(['user_id' => $user->id]);

    $response = $this
        ->withHeaders(apiHeadersFor($user))
        ->putJson("/api/v1/bookmarks/{$bookmark->id}", [
            'title' => 'Updated title',
            'url' => 'https://example.com/updated',
            'description' => 'Updated description',
            'folder_id' => $folder->id,
            'tags' => [$tag->id],
        ]);

    $response->assertOk()
        ->assertJsonPath('data.title', 'Updated title')
        ->assertJsonPath('data.url', 'https://example.com/updated')
        ->assertJsonPath('data.folder.id', $folder->id)
        ->assertJsonPath('data.tags.0.id', $tag->id);

    $this->assertDatabaseHas('bookmarks', [
        'id' => $bookmark->id,
        'title' => 'Updated title',
        'url' => 'https://example.com/updated',
        'description' => 'Updated description',
        'folder_id' => $folder->id,
    ]);

    $this->assertDatabaseHas('bookmark_tag', [
        'bookmark_id' => $bookmark->id,
        'tag_id' => $tag->id,
    ]);
});

test('authenticated users can delete a bookmark', function () {
    $user = User::factory()->create();
    $bookmark = Bookmark::factory()->create(['user_id' => $user->id]);

    $response = $this
        ->withHeaders(apiHeadersFor($user))
        ->deleteJson("/api/v1/bookmarks/{$bookmark->id}");

    $response->assertNoContent();
    $this->assertDatabaseMissing('bookmarks', ['id' => $bookmark->id]);
});

test('users cannot read another users bookmark', function () {
    $user = User::factory()->create();
    $otherUser = User::factory()->create();
    $bookmark = Bookmark::factory()->create(['user_id' => $otherUser->id]);

    $response = $this
        ->withHeaders(apiHeadersFor($user))
        ->getJson("/api/v1/bookmarks/{$bookmark->id}");

    $response->assertNotFound();
});
