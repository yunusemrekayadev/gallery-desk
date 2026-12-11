<?php

namespace Tests\Feature;

use App\Models\Artwork;
use App\Models\Exhibition;
use Database\Seeders\DemoGallerySeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GalleryVisibilityTest extends TestCase
{
    use RefreshDatabase;

    public function test_gallery_localizes_the_programme_and_uses_canonical_locale_routes(): void
    {
        $this->seed(DemoGallerySeeder::class);

        $this->get('/')->assertRedirect('/tr');
        $this->get('/en')->assertOk()->assertSee('lang="en"', false)->assertSee('Quiet Forms')
            ->assertSee('Between Tides')->assertDontSee('Field Notes');
        $this->get('/tr')->assertOk()->assertSee('lang="tr"', false)->assertSee('Sessiz Biçimler')
            ->assertSee('Gelgitler Arasında');
        $this->get('/fr')->assertNotFound();
    }

    public function test_public_details_hide_drafts_and_order_artworks(): void
    {
        $published = Exhibition::factory()->published()->create();
        $draft = Exhibition::factory()->create();
        Artwork::factory()->for($published)->create(['position' => 3, 'title_en' => 'Third listed work']);
        Artwork::factory()->for($published)->create(['position' => 1, 'title_en' => 'First listed work']);

        $this->get('/en/exhibitions/'.$published->slug)->assertOk()
            ->assertSeeInOrder(['First listed work', 'Third listed work'])
            ->assertSee('/tr/exhibitions/'.$published->slug);
        $this->get('/en/exhibitions/'.$draft->slug)->assertNotFound();
    }

    public function test_the_empty_gallery_has_a_localized_message(): void
    {
        $this->get('/en')->assertOk()->assertSee('There are no published exhibitions yet.');
    }

    public function test_the_theme_toggle_is_labelled_in_the_active_language(): void
    {
        $this->get('/en')->assertOk()
            ->assertSee('theme-init.js', false)
            ->assertSee('data-to-dark="Switch to dark theme"', false)
            ->assertSee('data-to-light="Switch to light theme"', false);
        $this->get('/tr')->assertOk()
            ->assertSee('data-to-dark="Koyu temaya geç"', false)
            ->assertSee('data-to-light="Açık temaya geç"', false);
    }
}
