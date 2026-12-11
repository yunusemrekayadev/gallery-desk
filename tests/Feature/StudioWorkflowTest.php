<?php

namespace Tests\Feature;

use App\Models\Artwork;
use App\Models\Exhibition;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class StudioWorkflowTest extends TestCase
{
    use RefreshDatabase;

    public function test_editors_sign_in_and_out_with_localized_session_feedback(): void
    {
        $editor = User::factory()->create(['password' => 'valid-editor-test-password']);

        $this->get('/tr/studio')->assertRedirect('/tr/studio/login');
        $this->get('/tr/studio/login')->assertOk()->assertSee('lang="tr"', false);
        $this->from('/en/studio/login')->post('/en/studio/login', [
            'email' => $editor->email, 'password' => 'incorrect',
        ])->assertRedirect('/en/studio/login')->assertSessionHasErrors('email');
        $this->assertGuest();
        $this->post('/en/studio/login', ['email' => strtoupper($editor->email), 'password' => 'valid-editor-test-password'])
            ->assertRedirect();
        $this->assertAuthenticatedAs($editor);
        $this->get('/en/studio')->assertOk()->assertSee('Exhibition desk');
        $this->post('/en/studio/logout')->assertRedirect();
        $this->assertGuest();
    }

    public function test_an_editor_creates_updates_and_publishes_a_bilingual_exhibition(): void
    {
        $this->actingAs(User::factory()->create());
        $values = Exhibition::factory()->raw(['slug' => 'paper-windows']);

        $this->get('/en/studio/exhibitions/create')->assertOk()->assertSee('English content');
        $this->post('/en/studio/exhibitions', $values)->assertRedirect();
        $exhibition = Exhibition::sole();
        $edit = "/en/studio/exhibitions/{$exhibition->id}/edit";
        $public = "/en/exhibitions/{$exhibition->slug}";

        $this->assertNull($exhibition->published_at);
        $this->get($public)->assertNotFound();
        $this->get('/en/studio?status=draft')->assertSee($exhibition->title_en);
        $this->get('/en/studio?status=published')->assertDontSee($exhibition->title_en);
        $this->get($edit)->assertOk();
        $this->put("/en/studio/exhibitions/{$exhibition->id}", array_replace($values, ['title_en' => 'Paper Windows']))
            ->assertRedirect($edit);
        $this->patch("/en/studio/exhibitions/{$exhibition->id}/publication", ['published' => true])->assertRedirect($edit);
        $this->get($public)->assertOk()->assertSee('Paper Windows');
        $this->get('/tr/exhibitions/paper-windows')->assertOk()->assertSee($values['title_tr']);
        $this->patch("/en/studio/exhibitions/{$exhibition->id}/publication", ['published' => false])->assertRedirect($edit);
        $this->get($public)->assertNotFound();
    }

    public function test_an_editor_cannot_reuse_a_slug_or_enter_an_inverted_date_range(): void
    {
        $this->actingAs(User::factory()->create());
        $exhibition = Exhibition::factory()->create();
        $input = Exhibition::factory()->raw(['slug' => $exhibition->slug, 'starts_on' => '2027-03-10', 'ends_on' => '2027-03-09']);

        $this->from('/tr/studio/exhibitions/create')->post('/tr/studio/exhibitions', $input)
            ->assertRedirect('/tr/studio/exhibitions/create')->assertSessionHasErrors(['slug', 'ends_on']);
        $this->assertDatabaseCount('exhibitions', 1);
    }

    public function test_uploads_follow_publication_and_are_cleaned_up_after_replacement_and_removal(): void
    {
        Storage::fake('local');
        $this->actingAs(User::factory()->create());
        $exhibition = Exhibition::factory()->create();
        $other = Exhibition::factory()->published()->create();
        $studio = "/en/studio/exhibitions/{$exhibition->id}/artworks";
        $values = Artwork::factory()->raw(['exhibition_id' => $exhibition->id]);

        $this->get($studio.'/create')->assertOk();
        $this->post($studio, $values + ['image' => UploadedFile::fake()->create('fake.webp', 10, 'image/webp')])
            ->assertSessionHasErrors('image');
        $this->post($studio, $values + ['image' => $this->artImage('still-ring')])->assertRedirect();
        $artwork = $exhibition->artworks()->sole();
        $firstFile = $artwork->image_path;
        Storage::disk('local')->assertExists($firstFile);
        $item = "{$studio}/{$artwork->id}";
        $public = "/en/exhibitions/{$exhibition->slug}/artworks/{$artwork->id}/image";

        $this->get($item.'/image')->assertOk()->assertHeader('X-Content-Type-Options', 'nosniff');
        $this->get($public)->assertNotFound();
        $this->get("/en/studio/exhibitions/{$other->id}/artworks/{$artwork->id}/edit")->assertNotFound();
        $this->patch("/en/studio/exhibitions/{$exhibition->id}/publication", ['published' => true]);
        $this->get($public)->assertOk()->assertHeader('Content-Type', 'image/webp');
        $this->get("/en/exhibitions/{$other->slug}/artworks/{$artwork->id}/image")->assertNotFound();

        $this->get($item.'/edit')->assertOk();
        $this->put($item, $values + ['image' => $this->artImage('folded-shadow')])->assertRedirect();
        $replacement = $artwork->refresh()->image_path;
        $this->assertNotSame($firstFile, $replacement);
        Storage::disk('local')->assertMissing($firstFile)->assertExists($replacement);
        $this->delete($item)->assertRedirect();
        $this->assertModelMissing($artwork);
        Storage::disk('local')->assertMissing($replacement);
        $this->get($public)->assertNotFound();
    }

    public function test_labels_support_both_languages_and_are_scoped_to_the_exhibition(): void
    {
        $this->actingAs(User::factory()->create());
        $exhibition = Exhibition::factory()->create();
        $work = Artwork::factory()->for($exhibition)->create(['title_en' => 'Paper Window', 'title_tr' => 'Kâğıt Pencere']);
        $other = Artwork::factory()->create();
        $labels = "/en/studio/exhibitions/{$exhibition->id}/labels";

        $response = $this->get($labels)->assertOk()->assertSeeInOrder([$work->title_tr, $work->title_en]);
        $this->get($labels.'?language=en&artwork='.$work->id)->assertOk()
            ->assertSee($work->title_en)->assertDontSee($work->title_tr);
        $this->get($labels.'?language=tr')->assertOk()->assertSee($work->title_tr)->assertDontSee($work->title_en);
        $this->get($labels.'?artwork='.$other->id)->assertNotFound();
        $response->assertSee('data-print', false);
    }

    private function artImage(string $name): UploadedFile
    {
        return new UploadedFile(public_path("images/{$name}.webp"), "{$name}.webp", null, null, true);
    }
}
