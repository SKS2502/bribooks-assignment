<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\User;
use App\Models\Book;

class BookTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Helper to get auth headers for a given user
     */
    protected function authHeaders(User $user): array
    {
        $token = auth('api')->login($user);
        return ['Authorization' => "Bearer $token"];
    }

    public function test_author_can_create_book()
    {
        $user = User::factory()->create(['role' => 'author']);

        $response = $this->withHeaders($this->authHeaders($user))
            ->postJson('/api/books', [
                'title' => 'My First Book',
                'description' => 'A great book about testing'
            ]);

        $response->assertStatus(201)
                 ->assertJsonFragment(['title' => 'My First Book']);
        
        $this->assertDatabaseHas('books', ['title' => 'My First Book', 'user_id' => $user->id]);
    }

    public function test_author_can_list_own_books()
    {
        $author = User::factory()->create(['role' => 'author']);
        Book::factory()->create(['user_id' => $author->id, 'title' => 'Author Book']);
        
        // Another author's book
        $other = User::factory()->create(['role' => 'author']);
        Book::factory()->create(['user_id' => $other->id, 'title' => 'Other Book']);

        $response = $this->withHeaders($this->authHeaders($author))
            ->getJson('/api/books');

        $response->assertStatus(200);
        $books = $response->json();
        $this->assertCount(1, $books);
        $this->assertEquals('Author Book', $books[0]['title']);
    }

    public function test_author_cannot_update_other_authors_book()
    {
        $author = User::factory()->create(['role' => 'author']);
        $other = User::factory()->create(['role' => 'author']);
        $book = Book::factory()->create(['user_id' => $other->id]);

        $response = $this->withHeaders($this->authHeaders($author))
            ->putJson("/api/books/{$book->id}", ['title' => 'Hacked']);

        $response->assertStatus(403);
    }

    public function test_published_book_cannot_be_updated()
    {
        $author = User::factory()->create(['role' => 'author']);
        $book = Book::factory()->create([
            'user_id' => $author->id,
            'status' => 'published'
        ]);

        $response = $this->withHeaders($this->authHeaders($author))
            ->putJson("/api/books/{$book->id}", ['title' => 'New Title']);

        $response->assertStatus(403);
    }

    public function test_author_can_delete_own_book()
    {
        $author = User::factory()->create(['role' => 'author']);
        $book = Book::factory()->create(['user_id' => $author->id]);

        $response = $this->withHeaders($this->authHeaders($author))
            ->deleteJson("/api/books/{$book->id}");

        $response->assertStatus(200);
        $this->assertDatabaseMissing('books', ['id' => $book->id]);
    }

    public function test_unauthenticated_user_cannot_access_books()
    {
        $response = $this->getJson('/api/books');
        $response->assertStatus(401);
    }
}
