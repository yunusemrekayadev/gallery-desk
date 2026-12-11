<?php

namespace App\Http\Controllers;

use App\Models\Exhibition;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class GalleryController extends Controller
{
    public function index(string $locale): View
    {
        $exhibitions = Exhibition::published()->with('cover')->latest('starts_on')->latest('id')->paginate(7);
        $featured = $exhibitions->currentPage() === 1 ? $exhibitions->getCollection()->shift() : null;

        return view('gallery.index', compact('exhibitions', 'featured'));
    }

    public function show(string $locale, string $exhibition): View
    {
        $record = Exhibition::published()->where('slug', $exhibition)->firstOrFail();
        $artworks = $record->artworks()->displayOrder()->paginate(12);

        return view('gallery.show', ['exhibition' => $record, 'artworks' => $artworks]);
    }

    public function image(string $locale, string $exhibition, string $artwork): StreamedResponse
    {
        $record = Exhibition::published()->where('slug', $exhibition)->firstOrFail();
        $work = $record->artworks()->findOrFail($artwork);
        $disk = Storage::disk('local');
        abort_unless($work->image_path && $disk->exists($work->image_path), 404);

        return $disk->response($work->image_path, headers: [
            'Cache-Control' => 'private, no-store',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }
}
