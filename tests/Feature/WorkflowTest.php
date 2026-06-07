<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\User;
use App\Models\Book;

class WorkflowTest extends TestCase
{
    use RefreshDatabase;

    protected function authHeaders(User $user): array
    {
        $token = auth('api')->login($user);
        return ['Authorization' => "Bearer $token"];
    }

    public function test_author_can_submit_book()
    {
        $author = User::factory()->create(['role' => 'author']);
        $book = Book::factory()->create(['user_id' => $author->id, 'status' => 'draft']);

        $response = $this->withHeaders($this->authHeaders($author))
            ->postJson("/api/books/{$book->id}/submit");

        $response->assertStatus(200);
        $this->assertDatabaseHas('books', ['id' => $book->id, 'status' => 'submitted']);
    }

    public function test_reviewer_can_approve_book()
    {
        $reviewer = User::factory()->create(['role' => 'reviewer']);
        $book = Book::factory()->create(['status' => 'submitted']);

        $response = $this->withHeaders($this->authHeaders($reviewer))
            ->postJson("/api/books/{$book->id}/approve");

        $response->assertStatus(200);
        $this->assertDatabaseHas('books', ['id' => $book->id, 'status' => 'approved']);
    }

    public function test_reviewer_can_reject_book()
    {
        $reviewer = User::factory()->create(['role' => 'reviewer']);
        $book = Book::factory()->create(['status' => 'submitted']);

        $response = $this->withHeaders($this->authHeaders($reviewer))
            ->postJson("/api/books/{$book->id}/reject");

        $response->assertStatus(200);
        $this->assertDatabaseHas('books', ['id' => $book->id, 'status' => 'draft']);
    }

    public function test_admin_can_publish_approved_book()
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $book = Book::factory()->create(['status' => 'approved']);

        $response = $this->withHeaders($this->authHeaders($admin))
            ->postJson("/api/books/{$book->id}/publish");

        $response->assertStatus(200);
        $this->assertDatabaseHas('books', ['id' => $book->id, 'status' => 'published']);
    }

    public function test_admin_cannot_publish_unapproved_book()
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $book = Book::factory()->create(['status' => 'draft']);

        $response = $this->withHeaders($this->authHeaders($admin))
            ->postJson("/api/books/{$book->id}/publish");

        $response->assertStatus(400);
    }

    public function test_author_cannot_approve_book()
    {
        $author = User::factory()->create(['role' => 'author']);
        $book = Book::factory()->create(['status' => 'submitted']);

        $response = $this->withHeaders($this->authHeaders($author))
            ->postJson("/api/books/{$book->id}/approve");

        $response->assertStatus(403);
    }

    public function test_reviewer_cannot_publish_book()
    {
        $reviewer = User::factory()->create(['role' => 'reviewer']);
        $book = Book::factory()->create(['status' => 'approved']);

        $response = $this->withHeaders($this->authHeaders($reviewer))
            ->postJson("/api/books/{$book->id}/publish");

        $response->assertStatus(403);
    }
}
