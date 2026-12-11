<?php

namespace Database\Seeders;

use App\Models\Exhibition;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DemoGallerySeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function (): void {
            $quiet = Exhibition::firstOrCreate(['slug' => 'quiet-forms'], [
                'title_en' => 'Quiet Forms', 'title_tr' => 'Sessiz Biçimler',
                'description_en' => 'An exhibition on clay, light, and the space between objects. Two artists work with fired earth to explore how a shape can hold a pause.',
                'description_tr' => 'Kil, ışık ve nesneler arasındaki boşluk üzerine bir sergi. İki sanatçı, bir biçimin duraklama hissini nasıl taşıyabileceğini pişmiş toprakla araştırıyor.',
                'venue_en' => 'North Gallery', 'venue_tr' => 'Kuzey Galerisi',
                'starts_on' => '2027-01-16', 'ends_on' => '2027-03-07', 'published_at' => now(),
            ]);
            if ($quiet->wasRecentlyCreated) {
                $quiet->artworks()->createMany([
                    ['artist' => 'Ada Varel', 'title_en' => 'Still Ring', 'title_tr' => 'Durgun Halka',
                        'medium_en' => 'Hand-built fired clay', 'medium_tr' => 'Elle biçimlendirilmiş pişmiş kil',
                        'year' => 2026, 'dimensions' => '56 × 60 × 18 cm', 'position' => 10, 'demo_image' => 'still-ring'],
                    ['artist' => 'Leo Arden', 'title_en' => 'Folded Shadow', 'title_tr' => 'Katlanan Gölge',
                        'medium_en' => 'Charcoal stoneware', 'medium_tr' => 'Kömür tonunda stoneware seramik',
                        'year' => 2026, 'dimensions' => '48 × 34 × 19 cm', 'position' => 20, 'demo_image' => 'folded-shadow'],
                ]);
            }

            $tides = Exhibition::firstOrCreate(['slug' => 'between-tides'], [
                'title_en' => 'Between Tides', 'title_tr' => 'Gelgitler Arasında',
                'description_en' => 'A study of shorelines translated into linen, thread, and layers of muted color.',
                'description_tr' => 'Kıyı çizgilerini keten, iplik ve soluk renk katmanlarıyla yorumlayan bir çalışma.',
                'venue_en' => 'Project Room', 'venue_tr' => 'Proje Salonu',
                'starts_on' => '2026-09-05', 'ends_on' => '2026-11-08', 'published_at' => now(),
            ]);
            if ($tides->wasRecentlyCreated) {
                $tides->artworks()->create(['artist' => 'Deniz Lora', 'title_en' => 'Shoreline Weave', 'title_tr' => 'Kıyı Dokuması',
                    'medium_en' => 'Linen and hand stitching', 'medium_tr' => 'Keten üzerine el dikişi',
                    'year' => 2026, 'dimensions' => '84 × 120 cm', 'position' => 10, 'demo_image' => 'shoreline-weave']);
            }

            Exhibition::firstOrCreate(['slug' => 'field-notes'], [
                'title_en' => 'Field Notes', 'title_tr' => 'Arazi Notları',
                'description_en' => 'Small observations gathered through drawing and photography.',
                'description_tr' => 'Çizim ve fotoğrafla bir araya getirilen küçük gözlemler.',
                'venue_en' => 'Project Room', 'venue_tr' => 'Proje Salonu',
                'starts_on' => '2027-03-13', 'ends_on' => '2027-05-02',
            ]);
        });
    }
}
