<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\User;
use App\Models\Book;
use App\Models\Chapter;

class VersionTest extends TestCase
{
    use RefreshDatabase;

    protected function authHeaders(User $user): array
    {
        $token = auth('api')->login($user);
        return ['Authorization' => "Bearer $token"];
    }

    public function test_author_can_create_version()
    {
        $author = User::factory()->create(['role' => 'author']);
        $book = Book::factory()->create(['user_id' => $author->id]);

        $chapter = Chapter::create([
            'book_id' => $book->id,
            'title' => 'Chapter 1',
            'order' => 1
        ]);

        $chapter->pages()->create([
            'page_number' => 1,
            'content' => 'Page content goes here'
        ]);

        $response = $this->withHeaders($this->authHeaders($author))
            ->postJson("/api/books/{$book->id}/versions");

        $response->assertStatus(201);
        $this->assertDatabaseHas('book_versions', ['book_id' => $book->id, 'version_number' => 1]);
    }

    public function test_version_snapshot_contains_book_data()
    {
        $author = User::factory()->create(['role' => 'author']);
        $book = Book::factory()->create([
            'user_id' => $author->id,
            'title' => 'Snapshot Book'
        ]);

        $chapter = Chapter::create([
            'book_id' => $book->id,
            'title' => 'First Chapter',
            'order' => 1
        ]);

        $chapter->pages()->create([
            'page_number' => 1,
            'content' => 'Some page content'
        ]);

        $response = $this->withHeaders($this->authHeaders($author))
            ->postJson("/api/books/{$book->id}/versions");

        $response->assertStatus(201);

        $version = $response->json();
        $snapshot = $version['snapshot_data'];

        $this->assertEquals('Snapshot Book', $snapshot['title']);
        $this->assertCount(1, $snapshot['chapters']);
        $this->assertEquals('First Chapter', $snapshot['chapters'][0]['title']);
    }

    public function test_version_numbers_auto_increment()
    {
        $author = User::factory()->create(['role' => 'author']);
        $book = Book::factory()->create(['user_id' => $author->id]);

        $this->withHeaders($this->authHeaders($author))
            ->postJson("/api/books/{$book->id}/versions");

        $this->withHeaders($this->authHeaders($author))
            ->postJson("/api/books/{$book->id}/versions");

        $response = $this->withHeaders($this->authHeaders($author))
            ->getJson("/api/books/{$book->id}/versions");

        $versions = $response->json();
        $this->assertCount(2, $versions);
        $this->assertEquals(2, $versions[0]['version_number']);
        $this->assertEquals(1, $versions[1]['version_number']);
    }
}
