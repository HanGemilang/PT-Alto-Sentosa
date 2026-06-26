<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\Admin;
use App\Models\Article;
use App\Models\Service;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Foundation\Testing\RefreshDatabase;

class AdminArticleAndServiceTest extends TestCase
{
    use RefreshDatabase;

    private Admin $admin;

    protected function setUp(): void
    {
        parent::setUp();

        // Create admin
        $this->admin = Admin::create([
            'name' => 'Admin Test',
            'email' => 'admin@company.com',
            'password' => bcrypt('password123'),
        ]);

        Storage::fake('public');
    }

    public function test_can_add_article_and_display_on_public_site(): void
    {
        // 1. Submit a new article via the Admin panel
        $image = UploadedFile::fake()->image('test_article.jpg');

        $response = $this->withSession([
            'admin_id' => $this->admin->id,
            'admin_name' => $this->admin->name,
        ])->post(route('admin.articles.store'), [
            'title' => 'Artikel Baru Test',
            'kategori' => 'Tips Industri',
            'description' => 'Ini deskripsi artikel test yang baru.',
            'content' => 'Ini konten lengkap artikel test yang baru.',
            'tags' => 'Test, Baru',
            'image' => $image,
        ]);

        $response->assertRedirect(route('admin.articles.index'));
        $this->assertDatabaseHas('articles', [
            'title' => 'Artikel Baru Test',
        ]);

        // Get the saved article
        $article = Article::where('title', 'Artikel Baru Test')->first();
        $this->assertNotNull($article->image);

        // Verify image was stored on the public disk under images/
        Storage::disk('public')->assertExists('images/' . $article->image);

        // 2. Access the public articles list page and verify it's displayed
        $publicResponse = $this->get(route('articles'));
        $publicResponse->assertStatus(200);
        $publicResponse->assertSee('Artikel Baru Test');
        $publicResponse->assertSee($article->image);

        // 3. Access the public article detail page and verify it's displayed
        $detailResponse = $this->get(route('articles.show', $article->id));
        $detailResponse->assertStatus(200);
        $detailResponse->assertSee('Artikel Baru Test');
        $detailResponse->assertSee('Ini konten lengkap artikel test yang baru.');
        $detailResponse->assertSee($article->image);
    }

    public function test_can_add_service_and_display_on_public_site(): void
    {
        // 1. Submit a new service via the Admin panel
        $image = UploadedFile::fake()->image('test_service.jpg');

        $response = $this->withSession([
            'admin_id' => $this->admin->id,
            'admin_name' => $this->admin->name,
        ])->post(route('admin.services.store'), [
            'title' => 'Service Baru Test',
            'description' => 'Deskripsi layanan baru untuk pengujian.',
            'image' => $image,
        ]);

        $response->assertRedirect(route('admin.services.index'));
        $this->assertDatabaseHas('services', [
            'title' => 'Service Baru Test',
        ]);

        // Get the saved service
        $service = Service::where('title', 'Service Baru Test')->first();
        $this->assertNotNull($service->image);

        // Verify image was stored on the public disk under images/
        Storage::disk('public')->assertExists('images/' . $service->image);

        // 2. Access the public services page and verify it's displayed
        $publicResponse = $this->get(route('services'));
        $publicResponse->assertStatus(200);
        $publicResponse->assertSee('Service Baru Test');
        $publicResponse->assertSee($service->image);

        // 3. Access the public service detail page and verify it's displayed
        $detailResponse = $this->get(route('services.show', $service->id));
        $detailResponse->assertStatus(200);
        $detailResponse->assertSee('Service Baru Test');
        $detailResponse->assertSee('Deskripsi layanan baru untuk pengujian.');
        $detailResponse->assertSee($service->image);
    }
}
