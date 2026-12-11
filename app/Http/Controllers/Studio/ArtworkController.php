<?php

namespace App\Http\Controllers\Studio;

use App\Http\Controllers\Controller;
use App\Http\Requests\ArtworkRequest;
use App\Models\Artwork;
use App\Models\Exhibition;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Throwable;

class ArtworkController extends Controller
{
    public function create(string $locale, Exhibition $exhibition): View
    {
        return view('studio.artwork-form', ['exhibition' => $exhibition, 'artwork' => new Artwork(['position' => 0])]);
    }

    public function store(ArtworkRequest $request, string $locale, Exhibition $exhibition): RedirectResponse
    {
        $this->persist($request, $exhibition);

        return $this->formRedirect($locale, $exhibition, 'artwork_saved');
    }

    public function edit(string $locale, Exhibition $exhibition, Artwork $artwork): View
    {
        return view('studio.artwork-form', compact('exhibition', 'artwork'));
    }

    public function update(ArtworkRequest $request, string $locale, Exhibition $exhibition, Artwork $artwork): RedirectResponse
    {
        $this->persist($request, $exhibition, $artwork);

        return $this->formRedirect($locale, $exhibition, 'artwork_saved');
    }

    public function destroy(string $locale, Exhibition $exhibition, Artwork $artwork): RedirectResponse
    {
        $path = DB::transaction(function () use ($exhibition, $artwork): ?string {
            $record = $exhibition->artworks()->findOrFail($artwork->id);
            $path = $record->image_path;
            $record->delete();

            return $path;
        }, 3);
        if ($path) {
            Storage::disk('local')->delete($path);
        }

        return $this->formRedirect($locale, $exhibition, 'artwork_deleted');
    }

    public function image(string $locale, Exhibition $exhibition, Artwork $artwork): StreamedResponse
    {
        $disk = Storage::disk('local');
        abort_unless($artwork->image_path && $disk->exists($artwork->image_path), 404);

        return $disk->response($artwork->image_path, headers: [
            'Cache-Control' => 'private, no-store',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    private function persist(ArtworkRequest $request, Exhibition $exhibition, ?Artwork $artwork = null): void
    {
        $values = $request->safe()->except('image');
        $disk = Storage::disk('local');
        $file = $request->file('image');
        $replacement = $file?->store('artworks', 'local');
        if ($file && $replacement === false) {
            throw ValidationException::withMessages(['image' => __('gallery.image_write_failed')]);
        }

        try {
            $oldFile = DB::transaction(function () use ($exhibition, $artwork, $values, $replacement): ?string {
                $record = $artwork
                    ? $exhibition->artworks()->findOrFail($artwork->id)
                    : $exhibition->artworks()->make();
                $previous = $record->image_path;
                $record->fill($values);
                if ($replacement) {
                    $record->image_path = $replacement;
                }
                $record->save();

                return $previous;
            }, 3);
        } catch (Throwable $error) {
            if ($replacement) {
                $disk->delete($replacement);
            }

            throw $error;
        }
        if ($replacement && $oldFile) {
            $disk->delete($oldFile);
        }
    }

    private function formRedirect(string $locale, Exhibition $exhibition, string $message): RedirectResponse
    {
        return redirect()->route('studio.exhibitions.edit', compact('locale', 'exhibition'))
            ->with('status', __('gallery.'.$message));
    }
}
