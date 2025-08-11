<?php
// Testing Buku (tests/Feature/BookTest.php)
namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\Book;
use App\Models\Buku;

class BookTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function it_can_display_book_list()
    {
        Buku::factory()->count(3)->create();

        $response = $this->get('/buku');

        $response->assertStatus(200);
        $response->assertViewHas('books');
    }

    /** @test */
    public function it_can_display_book_detail()
    {
        $book = Buku::factory()->create();

        $response = $this->get('/buku/' . $book->id);

        $response->assertStatus(200);
        $response->assertViewHas('book');
        $response->assertSee($book->title);
    }
}

