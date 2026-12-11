<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\File;

class ArtworkRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'artist' => ['required', 'string', 'max:120'],
            'title_en' => ['required', 'string', 'max:120'],
            'title_tr' => ['required', 'string', 'max:120'],
            'medium_en' => ['required', 'string', 'max:160'],
            'medium_tr' => ['required', 'string', 'max:160'],
            'year' => ['nullable', 'integer', 'between:1,2200'],
            'dimensions' => ['nullable', 'string', 'max:100'],
            'position' => ['required', 'integer', 'between:0,999'],
            'image' => ['nullable', File::image()->max(4096)->dimensions(Rule::dimensions()->maxWidth(6000)->maxHeight(6000)), 'mimes:jpeg,png,webp'],
        ];
    }

    public function attributes(): array
    {
        return __('gallery.artwork_fields');
    }
}
