<?php

namespace Tests\Feature\Admin;

use App\Models\Faq;
use App\Models\FaqCategory;
use App\Models\News;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ContentManagementTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;
    private User $editor;
    private FaqCategory $category;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->admin()->create();
        $this->editor = User::factory()->editor()->create();
        $this->category = FaqCategory::factory()->create(['name' => 'Pendaftaran', 'slug' => 'pendaftaran']);
    }

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get(route('admin.berita.index'))->assertRedirect(route('login'));
        $this->get(route('admin.faq.index'))->assertRedirect(route('login'));
    }

    public function test_editor_gets_403_on_user_management(): void
    {
        $this->actingAs($this->editor)
            ->get(route('admin.pengguna.index'))
            ->assertForbidden();
    }

    public function test_editor_gets_403_on_admin_only_modules(): void
    {
        $this->actingAs($this->editor)->get(route('admin.halaman.index'))->assertForbidden();
        $this->actingAs($this->editor)->get(route('admin.program-studi.index'))->assertForbidden();
        $this->actingAs($this->editor)->get(route('admin.fasilitas.index'))->assertForbidden();
    }

    public function test_admin_can_create_faq_and_it_appears_publicly(): void
    {
        $this->actingAs($this->admin)->post(route('admin.faq.store'), [
            'faq_category_id' => $this->category->id,
            'question' => 'Bagaimana cara membayar SPP lewat e-wallet?',
            'answer' => 'Pembayaran SPP dapat dilakukan lewat e-wallet dengan nomor tagihan pada portal akademik.',
            'is_published' => '1',
            'sort_order' => 1,
        ])->assertRedirect(route('admin.faq.index'));

        $this->assertDatabaseHas('faqs', [
            'question' => 'Bagaimana cara membayar SPP lewat e-wallet?',
            'is_published' => true,
        ]);

        $faq = Faq::where('question', 'like', '%e-wallet%')->firstOrFail();

        $this->get(route('bantuan.show', $faq->slug))->assertOk()->assertSee('e-wallet');
        $this->get(route('bantuan.index', ['q' => 'e-wallet']))->assertOk()->assertSee('Bagaimana cara membayar SPP');
    }

    public function test_draft_faq_returns_404_publicly(): void
    {
        $draft = Faq::factory()->draft()->create(['faq_category_id' => $this->category->id]);

        $this->get(route('bantuan.show', $draft->slug))->assertNotFound();
        $this->get(route('bantuan.index'))->assertDontSee($draft->question);
    }

    public function test_public_help_search_finds_faq_by_answer_keyword(): void
    {
        Faq::factory()->create([
            'faq_category_id' => $this->category->id,
            'question' => 'Kapan batas akhir registrasi?',
            'answer' => 'Batas akhir registrasi mata kuliah adalah pekan pertama semester.',
            'is_published' => true,
        ]);

        $this->get(route('bantuan.index', ['q' => 'pekan pertama']))
            ->assertOk()
            ->assertSee('Kapan batas akhir registrasi?');
    }

    public function test_category_with_faqs_cannot_be_deleted(): void
    {
        Faq::factory()->create(['faq_category_id' => $this->category->id]);

        $this->actingAs($this->admin)
            ->delete(route('admin.kategori-faq.destroy', $this->category))
            ->assertSessionHasErrors('kategori');

        $this->assertDatabaseHas('faq_categories', ['id' => $this->category->id]);
    }

    public function test_empty_category_can_be_deleted(): void
    {
        $this->actingAs($this->editor)
            ->delete(route('admin.kategori-faq.destroy', $this->category))
            ->assertRedirect(route('admin.kategori-faq.index'));

        $this->assertDatabaseMissing('faq_categories', ['id' => $this->category->id]);
    }

    public function test_generated_slugs_are_unique(): void
    {
        $payload = [
            'faq_category_id' => $this->category->id,
            'question' => 'Apakah ujian bisa susulan?',
            'answer' => 'Bisa, dengan bukti pendukung.',
            'is_published' => '1',
        ];

        $this->actingAs($this->admin)->post(route('admin.faq.store'), $payload);
        $this->actingAs($this->admin)->post(route('admin.faq.store'), $payload);

        $slugs = Faq::where('question', 'Apakah ujian bisa susulan?')->pluck('slug');

        $this->assertCount(2, $slugs);
        $this->assertSame(2, $slugs->unique()->count());
    }

    public function test_editor_can_create_published_news_with_image_upload(): void
    {
        Storage::fake(config('filesystems.default'));

        // JPEG 1x1 asli (tanpa bergantung ekstensi GD pada lingkungan test).
        $tempImage = tempnam(sys_get_temp_dir(), 'ujn-test-');
        file_put_contents($tempImage, base64_decode('/9j/4AAQSkZJRgABAQEAYABgAAD/2wBDAP//////////////////////////////////////////////////////////////////////////////////////2wBDAf//////////////////////////////////////////////////////////////////////////////////////wAARCAAQABADAREAAhEBAxEA/8QAFAABAAAAAAAAAAAAAAAAAAAACf/EABQQAQAAAAAAAAAAAAAAAAAAAAD/xAAUAQEAAAAAAAAAAAAAAAAAAAAA/8QAFBEBAAAAAAAAAAAAAAAAAAAAAP/aAAwDAQACEQMRAD8AvwH/2Q=='));
        $image = new UploadedFile($tempImage, 'cover.jpg', 'image/jpeg', null, true);

        $this->actingAs($this->editor)->post(route('admin.berita.store'), [
            'title' => 'Berita Baru Hasil Uji',
            'body' => 'Isi berita hasil uji yang akan tampil di halaman publik.',
            'excerpt' => 'Ringkasan berita uji.',
            'status' => 'terbit',
            'image' => $image,
        ])->assertRedirect(route('admin.berita.index'));

        $news = News::where('title', 'Berita Baru Hasil Uji')->firstOrFail();

        $this->assertNotNull($news->image_path);
        Storage::disk(config('filesystems.default'))->assertExists($news->image_path);
        $this->assertSame($this->editor->id, $news->user_id);

        $this->get(route('berita.show', $news->slug))->assertOk()->assertSee('Berita Baru Hasil Uji');
        $this->get(route('berita.index', ['cari' => 'Hasil Uji']))->assertOk()->assertSee('Berita Baru Hasil Uji');
    }

    public function test_draft_news_matching_search_excerpt_is_not_shown_publicly(): void
    {
        News::factory()->draft()->create([
            'title' => 'Berita Draf Rahasia',
            'excerpt' => 'kata kunci unikdraf123 ada di ringkasan draf',
            'body' => 'Isi draf.',
        ]);

        $this->get(route('berita.index', ['cari' => 'unikdraf123']))
            ->assertOk()
            ->assertDontSee('Berita Draf Rahasia');
    }

    public function test_admin_only_modules_are_accessible_by_admin(): void
    {
        $this->actingAs($this->admin)->get(route('admin.halaman.index'))->assertOk();
        $this->actingAs($this->admin)->get(route('admin.program-studi.index'))->assertOk();
        $this->actingAs($this->admin)->get(route('admin.fasilitas.index'))->assertOk();
        $this->actingAs($this->admin)->get(route('admin.pengguna.index'))->assertOk();
    }
}
