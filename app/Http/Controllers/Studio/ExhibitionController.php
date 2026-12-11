<?php

namespace App\Http\Controllers\Studio;

use App\Http\Controllers\Controller;
use App\Http\Requests\ExhibitionRequest;
use App\Models\Artwork;
use App\Models\Exhibition;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ExhibitionController extends Controller
{
    public function index(Request $request, string $locale): View
    {
        $status = $request->query('status');
        $query = Exhibition::with(['cover'])->withCount('artworks')->latest('updated_at')->latest('id');
        if ($status === 'published') {
            $query->published();
        } elseif ($status === 'draft') {
            $query->whereNull('published_at');
        }
        $exhibitions = $query->paginate(16)->withQueryString();
        $publishedCount = Exhibition::published()->count();
        $draftCount = Exhibition::whereNull('published_at')->count();
        $allArtwork = Artwork::count();

        return view('studio.index', compact('exhibitions', 'status', 'publishedCount', 'draftCount', 'allArtwork'));
    }

    public function create(string $locale): View
    {
        return view('studio.exhibition-form', ['exhibition' => new Exhibition]);
    }

    public function store(ExhibitionRequest $request, string $locale): RedirectResponse
    {
        $exhibition = Exhibition::create($request->validated());

        return $this->formRedirect($locale, $exhibition, 'draft_created');
    }

    public function edit(string $locale, Exhibition $exhibition): View
    {
        $artworks = $exhibition->artworks()->displayOrder()->paginate(14);

        return view('studio.exhibition-form', compact('exhibition', 'artworks'));
    }

    public function update(ExhibitionRequest $request, string $locale, Exhibition $exhibition): RedirectResponse
    {
        $exhibition->update($request->validated());

        return $this->formRedirect($locale, $exhibition, 'exhibition_saved');
    }

    public function publication(Request $request, string $locale, Exhibition $exhibition): RedirectResponse
    {
        $input = $request->validate(['published' => ['required', 'boolean']]);
        $publish = (bool) $input['published'];
        DB::transaction(function () use ($exhibition, $publish): void {
            $record = Exhibition::findOrFail($exhibition->id);
            $record->published_at = $publish ? ($record->published_at ?? now()) : null;
            $record->save();
        }, 3);

        return $this->formRedirect($locale, $exhibition, $publish ? 'exhibition_published' : 'exhibition_unpublished');
    }

    public function labels(Request $request, string $locale, Exhibition $exhibition): View
    {
        $selected = $request->query('language');
        $languages = match ($selected) {
            'en' => ['en'],
            'tr' => ['tr'],
            default => ['tr', 'en'],
        };
        $artworkId = $request->query('artwork');
        $works = $exhibition->artworks()->displayOrder();
        if ($artworkId !== null) {
            abort_unless(is_string($artworkId) && ctype_digit($artworkId), 404);
            $works->whereKey($artworkId);
        }
        $artworks = $works->get();
        abort_if($artworkId !== null && $artworks->isEmpty(), 404);

        return view('studio.labels', compact('exhibition', 'artworks', 'languages', 'artworkId'));
    }

    private function formRedirect(string $locale, Exhibition $exhibition, string $message): RedirectResponse
    {
        return redirect()->route('studio.exhibitions.edit', compact('locale', 'exhibition'))
            ->with('status', __('gallery.'.$message));
    }
}
