<?php

namespace Tests\Unit;

use App\Models\Exhibition;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class ExhibitionTest extends TestCase
{
    public function test_visibility_depends_on_a_publication_timestamp(): void
    {
        $this->travelTo(Carbon::parse('2027-01-10 12:00:00'));
        $exhibition = new Exhibition;

        $this->assertFalse($exhibition->visible());
        $exhibition->published_at = now()->addSecond();
        $this->assertFalse($exhibition->visible());
        $this->travel(1)->seconds();
        $this->assertTrue($exhibition->visible());
    }

    public function test_localized_fields_follow_the_application_or_explicit_locale(): void
    {
        $this->app->setLocale('tr');
        $exhibition = new Exhibition(['title_en' => 'Quiet Forms', 'title_tr' => 'Sessiz Biçimler']);

        $this->assertSame('Sessiz Biçimler', $exhibition->localized('title'));
        $this->assertSame('Quiet Forms', $exhibition->localized('title', 'en'));
    }
}
